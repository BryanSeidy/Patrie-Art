<?php use App\Core\View; $e = [View::class, 'e']; $err = fn (string $k) => $errors[$k] ?? null; ?>
<h1>Changer mon mot de passe</h1>
<?php if ($forced): ?><div class="alert alert-error" role="alert"><strong>Première connexion.</strong> Choisissez un mot de passe personnel avant de continuer.</div><?php endif; ?>
<?php if (!empty($errors['form'])): ?><div class="alert alert-error" role="alert"><?= $e($errors['form']) ?></div><?php endif; ?>
<form class="form narrow-form" method="post" action="<?= $b ?>/admin/mot-de-passe">
  <input type="hidden" name="_csrf" value="<?= $e($csrf) ?>">
  <div class="field"><label for="current">Mot de passe actuel</label><input id="current" name="current" type="password" autocomplete="current-password" required<?= $err('current') ? ' aria-invalid="true" aria-describedby="current-err"' : '' ?>><?php if ($err('current')): ?><p class="field-error" id="current-err"><?= $e($err('current')) ?></p><?php endif; ?></div>
  <div class="field"><label for="new">Nouveau mot de passe</label><input id="new" name="new" type="password" autocomplete="new-password" minlength="12" required aria-describedby="new-help<?= $err('new') ? ' new-err' : '' ?>"<?= $err('new') ? ' aria-invalid="true"' : '' ?>><p class="field-help" id="new-help">12 caractères minimum. Une phrase de passe facile à retenir est plus sûre qu’un mot court compliqué.</p><?php if ($err('new')): ?><p class="field-error" id="new-err"><?= $e($err('new')) ?></p><?php endif; ?></div>
  <div class="field"><label for="repeat">Répéter le nouveau mot de passe</label><input id="repeat" name="repeat" type="password" autocomplete="new-password" required<?= $err('repeat') ? ' aria-invalid="true" aria-describedby="repeat-err"' : '' ?>><?php if ($err('repeat')): ?><p class="field-error" id="repeat-err"><?= $e($err('repeat')) ?></p><?php endif; ?></div>
  <button class="btn btn-primary" type="submit">Enregistrer le mot de passe</button>
</form>
