<?php use App\Core\View; $e = [View::class, 'e']; ?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= $e($title) ?></title>
<link rel="stylesheet" href="<?= $b ?>/assets/css/tokens.css">
<link rel="stylesheet" href="<?= $b ?>/assets/css/components.css">
<link rel="stylesheet" href="<?= $b ?>/assets/css/admin.css">
</head>
<body class="admin admin-guest">
<main id="contenu" class="login-wrap">
<?= $content ?>
</main>
</body>
</html>
