<?php use App\Core\View; $e = [View::class, 'e']; ?>
<p><a href="<?= $b ?>/admin/demandes">← Toutes les demandes</a></p>
<h1><?= $e($row['subject']) ?></h1>
<?php if ($saved): ?><div class="alert alert-success" role="status">Modifications enregistrées.</div><?php endif; ?>
<?php if ($row['status'] === 'mail_failed'): ?><div class="alert alert-error" role="alert">La notification email de cette demande a échoué : l’équipe n’en a pas été informée. Prenez-la en charge ou répondez directement.</div><?php endif; ?>
<dl class="meta">
  <div><dt>Reçue le</dt><dd><?= $e(date('d/m/Y à H:i', strtotime($row['created_at']))) ?></dd></div>
  <div><dt>Type</dt><dd><?= $e($types[$row['form_type']] ?? $row['form_type']) ?></dd></div>
  <div><dt>De</dt><dd><?= $e($row['name']) ?></dd></div>
  <div><dt>Email</dt><dd><a href="mailto:<?= $e($row['email']) ?>"><?= $e($row['email']) ?></a></dd></div>
  <div><dt>Statut</dt><dd><span class="badge badge-<?= $e($row['status']) ?>"><?= $e($statuses[$row['status']] ?? $row['status']) ?></span></dd></div>
  <div><dt>Responsable</dt><dd><?= $e($row['assigned_name'] ?? 'Non attribuée') ?></dd></div>
</dl>
<h2 class="h2-small">Message</h2>
<div class="message-box"><?= nl2br($e($row['message'])) ?></div>
<h2 class="h2-small">Suivi</h2>
<form class="form form-inline" method="post" action="<?= $b ?>/admin/demandes/<?= (int) $row['id'] ?>">
  <input type="hidden" name="_csrf" value="<?= $e($csrf) ?>">
  <div class="field"><label for="status">Statut</label>
    <select id="status" name="status">
      <?php if (!in_array($row['status'], $setStatuses, true)): ?><option value="<?= $e($row['status']) ?>" selected><?= $e($statuses[$row['status']] ?? $row['status']) ?> (actuel)</option><?php endif; ?>
      <?php foreach ($setStatuses as $s): ?><option value="<?= $e($s) ?>"<?= $row['status'] === $s ? ' selected' : '' ?>><?= $e($statuses[$s]) ?></option><?php endforeach; ?>
    </select></div>
  <div class="field"><label for="assigned_to">Responsable</label>
    <select id="assigned_to" name="assigned_to"><option value="0">Non attribuée</option>
      <?php foreach ($users as $usr): ?><option value="<?= (int) $usr['id'] ?>"<?= (int) $row['assigned_to'] === (int) $usr['id'] ? ' selected' : '' ?>><?= $e($usr['name']) ?></option><?php endforeach; ?>
    </select></div>
  <button class="btn btn-primary" type="submit">Enregistrer</button>
</form>
<p class="muted small">Pour répondre, utilisez le lien email ci-dessus : la réponse part de votre messagerie.</p>
