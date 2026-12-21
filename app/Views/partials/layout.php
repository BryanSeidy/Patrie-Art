<?php
use App\Core\Config;
use App\Core\View;
$e = [View::class, 'e'];
$site = rtrim((string) Config::get('app.url', ''), '/');
$nav = [['/', 'Accueil'], ['/contact', 'Contact']];   // seules les pages réellement construites sont listées
$current = $path ?? '';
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
<meta property="og:image" content="<?= $e($site) ?>/images/Nuit_du_patrimoine_8.webp">
<?php endif; ?>
<meta name="theme-color" content="#432918">
<link rel="icon" type="image/png" sizes="32x32" href="<?= $b ?>/images/brand/favicon-32.png">
<link rel="apple-touch-icon" href="<?= $b ?>/images/brand/apple-touch-icon.png">
<link rel="preload" href="<?= $b ?>/assets/fonts/figtree-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= $b ?>/assets/css/tokens.css">
<link rel="stylesheet" href="<?= $b ?>/assets/css/components.css">
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>
<header class="site-header">
  <div class="container header-bar">
    <a class="brand" href="<?= $b ?>/" aria-label="PATRIE ART, accueil">
      <img src="<?= $b ?>/images/brand/patrieart-symbole-96.png" alt="" width="51" height="48">
      <span class="brand-name">PATRIE ART</span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal">Menu</button>
    <nav id="menu-principal" class="main-nav" aria-label="Navigation principale">
      <ul>
        <?php foreach ($nav as [$href, $label]): ?>
          <li><a href="<?= $b ?><?= $e($href) ?>"<?= $current === $href ? ' aria-current="page"' : '' ?>><?= $e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn-primary" href="<?= $b ?>/contact?type=partenariat">Collaborer avec nous</a>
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
    <div>
      <p class="footer-title">Nous joindre</p>
      <p><a href="mailto:contact@patrieart.com">contact@patrieart.com</a></p>
      <p><a href="<?= $b ?>/contact">Formulaire de contact</a></p>
    </div>
  </div>
  <div class="container footer-legal"><p>© <?= date('Y') ?> PATRIE ART. Tous droits réservés.</p></div>
</footer>
<script src="<?= $b ?>/assets/js/site.js" defer></script>
</body>
</html>
