<?php use App\Core\View; $e = [View::class, 'e']; ?>
<div class="login-card">
  <img src="<?= $b ?>/images/brand/patrieart-symbole-192.png" alt="" width="77" height="72">
  <h1>Administration</h1>
  <p class="muted">Espace réservé à l’équipe de PATRIE ART.</p>
  <?php if ($error): ?><div class="alert alert-error" role="alert"><?= $e($error) ?></div><?php endif; ?>
  <form class="form" method="post" action="<?= $b ?>/admin/connexion">
    <input type="hidden" name="_csrf" value="<?= $e($csrf) ?>">
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" required value="<?= $e($email) ?>"></div>
    <div class="field"><label for="password">Mot de passe</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
    <button class="btn btn-primary btn-block" type="submit">Se connecter</button>
  </form>
  <p class="muted small"><a href="<?= $b ?>/">← Retour au site</a></p>
</div>
