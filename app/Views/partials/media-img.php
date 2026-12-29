<?php
use App\Core\View;
/**
 * Helper de rendu unique d'image publique (lot 6) :
 * - si une variante WebP uploads/ existe pour le fichier source (même nom de base,
 *   générée par MediaService::ingest), elle est rendue avec srcset 480/960/1600 ;
 * - sinon, l'original de images/ est servi tel quel (transitoire avant import en base) ;
 * - toujours width/height explicites ; fetchpriority=high si $imgHero, sinon lazy.
 * Variables attendues : $imgSrc (chemin web commençant par /), $imgAlt,
 * $imgWidth, $imgHeight, $imgSizes (défaut), $imgHero (bool), $imgBaseMd (= $b).
 */
$e = [View::class, 'e'];
$srcset = '';
$src = $imgBaseMd . $imgSrc;
if (!empty($imgVariantBase)) {
    $baseName = basename(urldecode($imgSrc));
    $stem = pathinfo($baseName, PATHINFO_FILENAME);
    // MediaService nomme les variantes {hash16}-{width}.webp : on préfère une
    // correspondance explicite par le nom de base quand l'import les a produites.
    $candidates = [];
    foreach (glob(BASE_PATH . '/uploads/*/' . $stem . '-*.webp') ?: [] as $file) {
        if (preg_match('/-(\d+)\.webp$/', $file, $m)) {
            $candidates[(int) $m[1]] = $file;
        }
    }
    if ($candidates !== []) {
        ksort($candidates);
        $parts = [];
        foreach ($candidates as $w => $file) {
            $rel = str_replace('\\', '/', substr($file, strlen(BASE_PATH)));
            $parts[] = $imgBaseMd . $rel . ' ' . $w . 'w';
        }
        $srcset = implode(', ', $parts);
        $src = explode(' ', $parts[0])[0];
    }
}
?><img src="<?= $e($src) ?>"<?php if ($srcset !== ''): ?> srcset="<?= $e($srcset) ?>" sizes="<?= $e($imgSizes ?? '(max-width: 640px) 100vw, 33vw') ?>"<?php endif; ?> alt="<?= $e($imgAlt ?? '') ?>" width="<?= (int) ($imgWidth ?? 1200) ?>" height="<?= (int) ($imgHeight ?? 800) ?>"<?= !empty($imgHero) ? ' fetchpriority="high"' : ' loading="lazy"' ?> decoding="async">
