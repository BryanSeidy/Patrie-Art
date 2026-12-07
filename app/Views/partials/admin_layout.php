<?php
use App\Core\View;
$e = [View::class, 'e'];
$u = $user ?? null;
$forced = $u && (int) ($u['must_change_password'] ?? 0) === 1;
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= $e($title) ?></title>
<link rel="icon" href="/favicon.ico">
<link rel="stylesheet" href="/assets/css/tokens.css">
<link rel="stylesheet" href="/assets/css/components.css">
<link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin">
<a class="skip-link" href="#contenu">Aller au contenu</a>
<header class="admin-bar">
  <div class="container admin-bar-inner">
    <a class="brand" href="/admin"><img src="/images/patrieart_logo.png" alt="" width="36" height="36"><span class="brand-name">PATRIE ART · Administration</span></a>
    <?php if ($u): ?>
    <nav aria-label="Administration">
      <ul class="admin-nav">
        <?php if (!$forced): ?>
          <li><a href="/admin">Tableau de bord</a></li>
          <?php if (in_array($u['role'], ['admin', 'editor'], true)): ?><li><a href="/admin/demandes">Demandes</a></li><?php endif; ?>
          <li><a href="/admin/mot-de-passe">Mot de passe</a></li>
        <?php endif; ?>
        <li>
          <form method="post" action="/admin/deconnexion" class="inline-form">
            <input type="hidden" name="_csrf" value="<?= $e($csrf) ?>">
            <button class="btn btn-secondary btn-small" type="submit">Se déconnecter (<?= $e($u['name']) ?>)</button>
          </form>
        </li>
      </ul>
    </nav>
    <?php endif; ?>
  </div>
</header>
<main id="contenu" class="container admin-main">
<?= $content ?>
</main>
</body>
</html>
