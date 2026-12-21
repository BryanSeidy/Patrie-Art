<?php
declare(strict_types=1);

// Usage : php database/import-photos.php [--dry-run]
// Importe dans la médiathèque les images listées « importer » dans data/media-manifest.csv.
// Rejouable : une image déjà importée (même contenu) est reconnue et ignorée.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/bootstrap.php';

use App\Core\Config;
use App\Domain\MediaService;

Config::load();
$dry = in_array('--dry-run', $argv, true);
$fh = fopen(BASE_PATH . '/data/media-manifest.csv', 'r');
if ($fh === false) {
    fwrite(STDERR, "Manifeste introuvable.\n");
    exit(1);
}
$head = fgetcsv($fh);
$svc = new MediaService();
$stats = ['importees' => 0, 'deja_presentes' => 0, 'ignorees' => 0, 'erreurs' => 0];
while (($r = fgetcsv($fh)) !== false) {
    $row = array_combine($head, $r);
    if ($row['action'] !== 'importer') {
        $stats['ignorees']++;
        continue;
    }
    $path = BASE_PATH . '/' . $row['fichier'];
    if ($dry) {
        echo (is_file($path) ? 'OK  ' : 'ABSENT ') . $row['fichier'] . "\n";
        continue;
    }
    $res = $svc->ingest($path, basename($row['fichier']), [
        'alt_text' => $row['alt_provisoire'] ?: null,
        'caption' => $row['legende'] ?: null,
        'credit' => $row['credit'] ?: ($row['droits'] === 'third_party' ? 'Visuel d’un tiers' : 'PATRIE ART'),
        'rights_status' => $row['droits'] ?: 'unverified',
        'people_consent' => $row['consentement_personnes'] ?: 'unknown',
        'source' => 'import',
    ]);
    if (!$res['ok']) {
        $stats['erreurs']++;
        fwrite(STDERR, "ERREUR {$row['fichier']} : {$res['error']}\n");
    } elseif ($res['duplicate']) {
        $stats['deja_presentes']++;
    } else {
        $stats['importees']++;
    }
}
fclose($fh);
foreach ($stats as $k => $v) {
    echo str_pad($k, 16) . $v . "\n";
}
