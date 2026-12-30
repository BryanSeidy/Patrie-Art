<?php
use App\Core\Config;
use App\Core\View;
$e = [View::class, 'e'];
$site = rtrim((string) Config::get('app.url', ''), '/');
$nav = [['/association', 'L’association'], ['/actions', 'Nos actions'], ['/projets', 'Projets'], ['/evenements', 'Événements'], ['/galerie', 'Galerie'], ['/actualites', 'Actualités']];
$current = $path ?? '';
$v = '20261222';
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($title) ?></title>
<?php if (!empty($description)): ?><meta name="description" content="<?= $e($description) ?>">
<?php endif; ?>
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex">
<?php else: ?><link rel="canonical" href="<?= $e($site . $current) ?>">
<meta property="og:title" content="<?= $e($title) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= $e($site . $current) ?>">
<meta property="og:image" content="<?= $e($site) ?><?= $e($ogImage ?? '/images/Nuit_du_patrimoine_8.webp') ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $e($title) ?>">
<meta name="twitter:description" content="<?= $e($description) ?>">
<meta name="twitter:image" content="<?= $e($site) ?><?= $e($ogImage ?? '/images/Nuit_du_patrimoine_8.webp') ?>">
<?php endif; ?>
<meta name="theme-color" content="#432918">
<link rel="icon" type="image/svg+xml" href="<?= $b ?>/favicon.svg">
<link rel="icon" type="image/png" sizes="48x48" href="<?= $b ?>/images/brand/favicon-48.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= $b ?>/images/brand/favicon-32.png">
<link rel="shortcut icon" href="<?= $b ?>/favicon.ico">
<link rel="apple-touch-icon" href="<?= $b ?>/images/brand/apple-touch-icon.png">
<link rel="preload" href="<?= $b ?>/assets/fonts/figtree-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= $b ?>/assets/fonts/fraunces-latin-opsz-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= $b ?>/assets/css/tokens.css?v=<?= $v ?>">
<link rel="stylesheet" href="<?= $b ?>/assets/css/components.css?v=<?= $v ?>">
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>
<header class="site-header">
  <div class="container header-bar">
    <a class="brand" href="<?= $b ?>/" aria-label="PATRIE ART, accueil">
      <img src="<?= $b ?>/images/brand/patrieart-symbole-96.png" alt="" width="51" height="48">
      <span class="brand-name">PATRIE ART</span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Ouvrir le menu"><span class="nav-toggle-icon" aria-hidden="true"></span></button>
    <nav id="menu-principal" class="main-nav" aria-label="Navigation principale">
      <ul>
        <?php foreach ($nav as [$href, $label]): ?>
          <li><a href="<?= $b ?><?= $e($href) ?>"<?= ($current === $href || str_starts_with($current, $href . '/')) ? ' aria-current="page"' : '' ?>><?= $e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn-primary" href="<?= $b ?>/soutenir">Nous soutenir</a>
    </nav>
  </div>
</header>
<main id="contenu">
<?= $content ?>
</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <img class="footer-logo" src="<?= $b ?>/images/brand/patrieart-symbole-clair-192.png" alt="" width="64" height="60">
      <p class="footer-brand">PATRIE ART</p>
      <p>Association culturelle basée à Douala, Cameroun. Depuis 2011.</p>
      <p class="devise">« Ensemble construisons une identité camerounaise »</p>
    </div>
    <nav aria-label="Découvrir">
      <p class="footer-title">Découvrir</p>
      <ul class="footer-links">
        <li><a href="<?= $b ?>/association/histoire">Notre histoire</a></li>
        <li><a href="<?= $b ?>/association/partenaires">Nos partenaires</a></li>
        <li><a href="<?= $b ?>/galerie">Galerie photos</a></li>
        <li><a href="<?= $b ?>/actualites">Actualités</a></li>
      </ul>
    </nav>
    <nav aria-label="Participer">
      <p class="footer-title">Participer</p>
      <ul class="footer-links">
        <li><a href="<?= $b ?>/sengager">S’engager</a></li>
        <li><a href="<?= $b ?>/soutenir">Nous soutenir</a></li>
        <li><a href="<?= $b ?>/evenements">Événements</a></li>
        <li><a href="<?= $b ?>/plan-du-site">Plan du site</a></li>
      </ul>
    </nav>
    <div>
      <p class="footer-title">Nous joindre</p>
      <p><a href="mailto:contact@patrieart.com">contact@patrieart.com</a></p>
      <?php if (!empty($contactInfo)): ?>
        <?php foreach ($contactInfo['tels'] as $tel): ?><p><a href="tel:<?= $e(str_replace(' ', '', $tel)) ?>"><?= $e($tel) ?></a></p><?php endforeach; ?>
        <p><?= $e($contactInfo['address']) ?></p>
      <?php endif; ?>
      <p><a href="<?= $b ?>/contact">Formulaire de contact</a></p>
    </div>
  </div>
  <div class="container footer-legal"><p>© <?= date('Y') ?> PATRIE ART. Tous droits réservés.</p></div>
</footer>
<button type="button" class="back-to-top" id="retour-haut" aria-label="Retour en haut de la page" hidden>&uarr;</button>
<div class="lightbox" id="visionneuse" role="dialog" aria-modal="true" aria-label="Visionneuse de photographies" hidden>
  <button type="button" class="lb-btn lb-close" aria-label="Fermer la visionneuse">&times;</button>
  <button type="button" class="lb-btn lb-prev" aria-label="Photographie précédente">&#8249;</button>
  <figure class="lb-figure">
    <img class="lb-img" src="" alt="">
    <figcaption class="lb-caption" aria-live="polite"></figcaption>
  </figure>
  <button type="button" class="lb-btn lb-next" aria-label="Photographie suivante">&#8250;</button>
</div>
<script src="<?= $b ?>/assets/js/site.js?v=<?= $v ?>" defer></script>
</body>
</html>
