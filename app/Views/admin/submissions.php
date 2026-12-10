<?php use App\Core\View; $e = [View::class, 'e']; ?>
<h1>Demandes reçues</h1>
<form class="filters" method="get" action="<?= $b ?>/admin/demandes">
  <label for="statut">Filtrer par statut</label>
  <select id="statut" name="statut"><option value="">Tous</option><?php foreach ($statuses as $k => $label): ?><option value="<?= $e($k) ?>"<?= $filter === $k ? ' selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?></select>
  <button class="btn btn-secondary btn-small" type="submit">Appliquer</button>
</form>
<?php if (!$rows): ?>
  <p>Aucune demande<?= $filter !== '' ? ' avec ce statut' : '' ?>.</p>
<?php else: ?>
<div class="table-wrap">
<table class="table">
  <caption class="sr-only">Liste des demandes</caption>
  <thead><tr><th scope="col">N°</th><th scope="col">Date</th><th scope="col">Type</th><th scope="col">De</th><th scope="col">Objet</th><th scope="col">Statut</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><a href="<?= $b ?>/admin/demandes/<?= (int) $r['id'] ?>"><?= (int) $r['id'] ?></a></td>
      <td><?= $e(date('d/m/Y H:i', strtotime($r['created_at']))) ?></td>
      <td><?= $e($types[$r['form_type']] ?? $r['form_type']) ?></td>
      <td><?= $e($r['name']) ?></td>
      <td><a href="<?= $b ?>/admin/demandes/<?= (int) $r['id'] ?>"><?= $e($r['subject']) ?></a></td>
      <td><span class="badge badge-<?= $e($r['status']) ?>"><?= $e($statuses[$r['status']] ?? $r['status']) ?></span></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
