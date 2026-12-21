<?php
declare(strict_types=1);

// Test d'intégration (nécessite une base de test) : php tests/media_integration.php
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/bootstrap.php';

use App\Core\Config;
use App\Core\Db;
use App\Domain\MediaService;

Config::load();
$pdo = Db::pdo();
$pdo->exec('DELETE FROM media');
$svc = new MediaService();
$fail = 0;
$n = 0;
function check(string $name, bool $ok): void
{
    global $fail, $n;
    $n++;
    if (!$ok) {
        $fail++;
        echo "ÉCHEC : $name\n";
    }
}
$tmp = sys_get_temp_dir() . '/pa_media_test';
@mkdir($tmp);

$photo = BASE_PATH . '/images/Ateliers.jpg';
$r = $svc->ingest($photo, 'Ateliers.jpg', ['alt_text' => 'Atelier', 'rights_status' => 'owned', 'source' => 'test']);
check('photo valide acceptée', $r['ok'] && !$r['duplicate'] && $r['id'] > 0);
$row = $pdo->query('SELECT * FROM media WHERE id=' . (int) $r['id'])->fetch();
$variants = json_decode($row['variants'], true);
check('variantes générées (>=1)', is_array($variants) && count($variants) >= 1);
foreach ($variants as $w => $p) {
    $f = BASE_PATH . '/uploads/' . $p;
    $dim = @getimagesize($f);
    check("variante $w px existe et a la bonne largeur", is_file($f) && $dim && $dim[0] === (int) $w);
}
$conf = BASE_PATH . '/images/conference.jpg';
$rc = $svc->ingest($conf, 'conference.jpg');
$pc = $pdo->query('SELECT path FROM media WHERE id=' . (int) $rc['id'])->fetchColumn();
check('variante principale plus légère que la source (photo 1600 px)', filesize(BASE_PATH . '/uploads/' . $pc) < filesize($conf));

$r2 = $svc->ingest($photo, 'copie.jpg');
check('doublon détecté, même id', $r2['ok'] && $r2['duplicate'] && $r2['id'] === $r['id']);

file_put_contents("$tmp/faux.jpg", "ceci n'est pas une image <?php system('id'); ?>");
check('texte renommé .jpg refusé', !$svc->ingest("$tmp/faux.jpg", 'faux.jpg')['ok']);

file_put_contents("$tmp/shell.php.jpg", '<?php echo 1;');
check('script PHP refusé', !$svc->ingest("$tmp/shell.php.jpg", 'shell.php.jpg')['ok']);

$im = imagecreatetruecolor(300, 200);
imagefill($im, 0, 0, imagecolorallocate($im, 200, 50, 20));
imagejpeg($im, "$tmp/poly.jpg", 90);
imagedestroy($im);
file_put_contents("$tmp/poly.jpg", "\n<?php echo 'PWNED'; ?>", FILE_APPEND);
$r5 = $svc->ingest("$tmp/poly.jpg", 'poly.jpg');
check('polyglotte accepté mais ré-encodé', $r5['ok']);
$clean = true;
foreach (json_decode($pdo->query('SELECT variants FROM media WHERE id=' . (int) $r5['id'])->fetchColumn(), true) as $p) {
    if (str_contains((string) file_get_contents(BASE_PATH . '/uploads/' . $p), '<?php')) {
        $clean = false;
    }
}
check('aucun code PHP dans les fichiers produits', $clean);

$im = imagecreatetruecolor(400, 300);
imagefill($im, 0, 0, imagecolorallocate($im, 10, 120, 40));
imagejpeg($im, "$tmp/exif.jpg", 90);
$jpg = (string) file_get_contents("$tmp/exif.jpg");
$exifPayload = "Exif\0\0MM\0*\0\0\0\10GPS-LAT-4.05-LON-9.70";
$jpg = substr($jpg, 0, 2) . "\xFF\xE1" . pack('n', strlen($exifPayload) + 2) . $exifPayload . substr($jpg, 2);
file_put_contents("$tmp/exif.jpg", $jpg);
check('fichier test contient bien des métadonnées', str_contains($jpg, 'GPS-LAT'));
$r6 = $svc->ingest("$tmp/exif.jpg", 'exif.jpg');
$leak = false;
foreach (json_decode($pdo->query('SELECT variants FROM media WHERE id=' . (int) $r6['id'])->fetchColumn(), true) as $p) {
    if (str_contains((string) file_get_contents(BASE_PATH . '/uploads/' . $p), 'GPS-LAT')) {
        $leak = true;
    }
}
check('métadonnées (GPS) supprimées', $r6['ok'] && !$leak);

$im = imagecreatetruecolor(200, 200);
imagealphablending($im, false);
imagesavealpha($im, true);
imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127));
imagepng($im, "$tmp/t.png");
check('PNG transparent accepté', $svc->ingest("$tmp/t.png", 't.png')['ok']);

$big = imagecreate(8000, 8000);
imagecolorallocate($big, 1, 2, 3);
imagepng($big, "$tmp/big.png");
imagedestroy($big);
check('image gigantesque refusée', !$svc->ingest("$tmp/big.png", 'big.png')['ok']);

file_put_contents("$tmp/vide.jpg", '');
check('fichier vide refusé', !$svc->ingest("$tmp/vide.jpg", 'vide.jpg')['ok']);

foreach (glob("$tmp/*") ?: [] as $f) {
    @unlink($f);
}
@rmdir($tmp);
echo $fail === 0 ? "OK : $n vérifications réussies.\n" : "$fail échec(s) sur $n.\n";
exit($fail === 0 ? 0 : 1);
