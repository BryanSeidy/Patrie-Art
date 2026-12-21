<?php
declare(strict_types=1);

namespace App\Domain;

use App\Core\Db;

/**
 * Pipeline d'images : valide, ré-encode (retire EXIF/GPS et tout contenu caché), redresse,
 * génère des variantes WebP responsives. Utilisé par l'administration, l'import et, plus tard, l'API.
 */
final class MediaService
{
    public const WIDTHS = [480, 960, 1600];
    public const MAX_BYTES = 25 * 1024 * 1024;
    public const MAX_PIXELS = 60000000;
    private const ALLOWED = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    /**
     * @param array<string,mixed> $meta alt_text, caption, credit, taken_on, place, rights_status, people_consent, source
     * @return array{ok:bool,id:?int,duplicate:bool,error:?string}
     */
    public function ingest(string $tmpPath, string $originalName, array $meta = []): array
    {
        if (!is_file($tmpPath) || filesize($tmpPath) === 0) {
            return $this->fail('Fichier vide ou introuvable.');
        }
        if (filesize($tmpPath) > self::MAX_BYTES) {
            return $this->fail('Fichier trop volumineux (25 Mo maximum).');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmpPath);
        if (!isset(self::ALLOWED[$mime])) {
            return $this->fail('Format non accepté. Utilisez JPEG, PNG ou WebP.');
        }
        $info = @getimagesize($tmpPath);
        if ($info === false || $info[0] < 1 || $info[1] < 1) {
            return $this->fail('Image illisible.');
        }
        if ($info[0] * $info[1] > self::MAX_PIXELS) {
            return $this->fail('Image trop grande (dimensions).');
        }

        $hash = hash_file('sha256', $tmpPath);
        $pdo = Db::pdo();
        $st = $pdo->prepare('SELECT id FROM media WHERE content_hash = ?');
        $st->execute([$hash]);
        if (($existing = $st->fetchColumn()) !== false) {
            return ['ok' => true, 'id' => (int) $existing, 'duplicate' => true, 'error' => null];
        }

        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmpPath),
            'image/png' => @imagecreatefrompng($tmpPath),
            default => @imagecreatefromwebp($tmpPath),
        };
        if ($src === false) {
            return $this->fail('Image corrompue ou non décodable.');
        }
        $src = $this->orient($src, $mime, $tmpPath);
        $w = imagesx($src);
        $h = imagesy($src);

        $dir = BASE_PATH . '/uploads/' . date('Y/m');
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return $this->fail('Dossier de téléversement inaccessible.');
        }
        $base = substr($hash, 0, 16);
        $useWebp = function_exists('imagewebp');
        $ext = $useWebp ? 'webp' : 'jpg';
        $variants = [];
        foreach (self::WIDTHS as $target) {
            $tw = min($target, $w);
            if (isset($variants[$tw])) {
                continue;
            }
            $th = (int) round($h * $tw / $w);
            $dst = imagecreatetruecolor($tw, $th);
            if ($useWebp) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
            } else {
                imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
            }
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $tw, $th, $w, $h);
            $file = "$dir/$base-$tw.$ext";
            $ok = $useWebp ? imagewebp($dst, $file, 76) : imagejpeg($dst, $file, 84);
            imagedestroy($dst);
            if (!$ok) {
                return $this->fail('Écriture de la variante impossible.');
            }
            @chmod($file, 0644);
            $variants[$tw] = date('Y/m') . "/$base-$tw.$ext";
        }
        imagedestroy($src);
        ksort($variants);
        $largest = max(array_keys($variants));

        $pdo->prepare('INSERT INTO media (path, mime, size_bytes, width, height, variants, original_name, alt_text, caption, credit, taken_on, place, rights_status, people_consent, content_hash, source, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())')->execute([
            $variants[$largest], $useWebp ? 'image/webp' : 'image/jpeg', (int) filesize($dir . '/' . basename($variants[$largest])),
            $largest, (int) round($h * $largest / $w), json_encode($variants), mb_substr(basename($originalName), 0, 190),
            $meta['alt_text'] ?? null, $meta['caption'] ?? null, $meta['credit'] ?? null, $meta['taken_on'] ?? null, $meta['place'] ?? null,
            $meta['rights_status'] ?? 'unverified', $meta['people_consent'] ?? 'unknown', $hash, $meta['source'] ?? 'admin',
        ]);
        return ['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'duplicate' => false, 'error' => null];
    }

    /** Attribut srcset pour un média (l'appelant échappe en sortie). */
    public static function srcset(array $media): string
    {
        $parts = [];
        foreach ((array) json_decode((string) ($media['variants'] ?? '[]'), true) as $width => $path) {
            $parts[] = '/uploads/' . $path . ' ' . $width . 'w';
        }
        return implode(', ', $parts);
    }

    private function orient(\GdImage $img, string $mime, string $path): \GdImage
    {
        if ($mime !== 'image/jpeg' || !function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($path);
        $o = (int) ($exif['Orientation'] ?? 1);
        $rot = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($rot !== 0 && ($r = imagerotate($img, $rot, 0)) !== false) {
            imagedestroy($img);
            return $r;
        }
        return $img;
    }

    /** @return array{ok:bool,id:?int,duplicate:bool,error:?string} */
    private function fail(string $msg): array
    {
        return ['ok' => false, 'id' => null, 'duplicate' => false, 'error' => $msg];
    }
}
