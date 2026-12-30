<?php use App\Core\View; $e = [View::class, 'e']; ?>
<nav class="container crumbs" aria-label="Fil d’Ariane"><a href="<?= $b ?>/">Accueil</a> <span aria-hidden="true">›</span> <a href="<?= $b ?>/actions">Nos actions</a> <span aria-hidden="true">›</span> <span aria-current="page"><?= $e($axe['title']) ?></span></nav>
<div class="container detail-return"><a class="return-link" href="<?= $b ?>/actions">Retour à nos actions</a></div>
<section class="page-head">
  <div class="container split">
    <div>
      <p class="eyebrow reveal">Nos actions</p>
      <h1 class="reveal d1"><?= $e($axe['title']) ?></h1>
      <p class="lead-dark reveal d2"><?= $e($axe['long']) ?></p>
    </div>
    <figure class="photo reveal d1">
      <img src="<?= $b ?><?= $e($axe['image']) ?>" alt="<?= $e($axe['alt']) ?>" width="1200" height="800" loading="lazy">
      <figcaption>Photographie : PATRIE ART</figcaption>
    </figure>
  </div>
</section>
<?php if ($projects): ?>
<section class="section section-soft">
  <div class="container">
    <h2 class="reveal">Projets liés</h2>
    <div class="cards-grid">
      <?php foreach ($projects as $i => $project): $cardIndex = $i; $card = ['href' => '/projets/' . $project['slug'], 'image' => $project['image'], 'alt' => $project['alt'], 'title' => $project['title'], 'text' => $project['excerpt'], 'badge' => $project['status']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
