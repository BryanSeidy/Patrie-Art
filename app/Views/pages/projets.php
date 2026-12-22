<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">Nos projets</p>
    <h1 class="reveal">Des projets documentés,<br>des résultats sourcés</h1>
    <p class="lead-dark reveal d1">Chaque fiche indique ses faits clés et la source qui les établit.</p>
    <form class="filters reveal d2" method="get" action="<?= $b ?>/projets">
      <label for="filtre-axe">Filtrer par axe</label>
      <select id="filtre-axe" name="axe">
        <option value="">Tous les axes</option>
        <?php foreach ($axes as $axe): ?>
          <option value="<?= $e($axe['slug']) ?>"<?= $axeFilter === $axe['slug'] ? ' selected' : '' ?>><?= $e($axe['title']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-secondary" type="submit">Filtrer</button>
    </form>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php if ($projects): ?>
      <div class="cards-grid">
        <?php foreach ($projects as $i => $project): $cardIndex = $i; $card = ['href' => '/projets/' . $project['slug'], 'image' => $project['image'], 'alt' => $project['alt'], 'title' => $project['title'], 'text' => $project['excerpt'], 'badge' => $project['status']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
      </div>
    <?php else: ?>
      <p class="empty-state reveal">Aucun projet documenté pour cet axe pour le moment.</p>
    <?php endif; ?>
  </div>
</section>
