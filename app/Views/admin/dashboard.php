<?php use App\Core\View; $e = [View::class, 'e']; ?>
<h1>Bonjour <?= $e($user['name']) ?></h1>
<p class="muted">Votre rôle : <strong><?= $e(['admin' => 'Administrateur', 'editor' => 'Éditeur', 'contributor' => 'Contributeur'][$user['role']] ?? $user['role']) ?></strong>.</p>
<?php if (in_array($user['role'], ['admin', 'editor'], true)): ?>
  <h2 class="h2-small">Demandes reçues via le site</h2>
  <?php if (!$counts): ?>
    <p>Aucune demande pour le moment.</p>
  <?php else: ?>
    <ul class="stats">
      <?php foreach ($statuses as $k => $label): if (empty($counts[$k])) continue; ?>
        <li class="stat"><span class="stat-value"><?= (int) $counts[$k] ?></span><span class="stat-label"><a href="<?= $b ?>/admin/demandes?statut=<?= $e($k) ?>"><?= $e($label) ?></a></span></li>
      <?php endforeach; ?>
    </ul>
    <?php if (!empty($counts['mail_failed'])): ?><div class="alert alert-error" role="alert"><strong>À traiter :</strong> <?= (int) $counts['mail_failed'] ?> demande(s) enregistrée(s) dont la notification email a échoué. L’équipe n’a pas été prévenue : ouvrez-les dans « Demandes ».</div><?php endif; ?>
  <?php endif; ?>
  <p><a class="btn btn-primary" href="<?= $b ?>/admin/demandes">Voir les demandes</a></p>
<?php else: ?>
  <p>Votre espace de contribution sera disponible avec la gestion des contenus.</p>
<?php endif; ?>
