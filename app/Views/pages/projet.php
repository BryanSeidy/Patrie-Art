<?php use App\Core\View; $e = [View::class, 'e']; ?>
<nav class="container crumbs" aria-label="Fil d’Ariane"><a href="<?= $b ?>/">Accueil</a> <span aria-hidden="true">›</span> <a href="<?= $b ?>/projets">Projets</a> <span aria-hidden="true">›</span> <span aria-current="page"><?= $e($project['title']) ?></span></nav>
<div class="container detail-return"><a class="return-link" href="<?= $b ?>/projets">Tous les projets</a></div>
<section class="detail-hero">
  <div class="container split">
    <div>
      <p class="eyebrow reveal"><?= $e($project['status']) ?></p>
      <h1 class="reveal d1"><?= $e($project['title']) ?></h1>
      <p class="lead-dark reveal d2"><?= $e($project['excerpt']) ?></p>
      <dl class="facts reveal d3">
        <?php foreach ($project['facts'] as $label => $value): ?>
          <div><dt><?= $e($label) ?></dt><dd><?= $e($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <p class="actions reveal d3">
        <a class="btn btn-primary btn-arrow" href="<?= $b ?>/contact?type=partenariat">Nous écrire à propos de ce projet</a>
      </p>
      <p class="note">Source : <?= $e($project['source']) ?></p>
    </div>
    <figure class="photo reveal d1">
      <img src="<?= $b ?><?= $e($project['image']) ?>" alt="<?= $e($project['alt']) ?>" width="1200" height="800" loading="lazy">
      <figcaption>Photographie : PATRIE ART</figcaption>
    </figure>
  </div>
</section>
<section class="section">
  <div class="container narrow">
    <?php foreach ($project['text'] as $para): ?><p class="reveal"><?= $e($para) ?></p><?php endforeach; ?>
  </div>
</section>
<?php if ($related): ?>
<section class="section section-soft">
  <div class="container">
    <h2 class="reveal">Projets du même axe</h2>
    <div class="cards-grid">
      <?php foreach ($related as $i => $rel): $cardIndex = $i; $card = ['href' => '/projets/' . $rel['slug'], 'image' => $rel['image'], 'alt' => $rel['alt'], 'title' => $rel['title'], 'text' => $rel['excerpt'], 'badge' => $rel['status']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<script type="application/ld+json">
<?= json_encode(['@context' => 'https://schema.org', '@type' => 'CreativeWork', 'name' => $project['title'], 'description' => $project['excerpt'], 'author' => ['@type' => 'NGO', 'name' => 'PATRIE ART']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
<?php $siteBase = rtrim((string) \App\Core\Config::get('app.url', ''), '/'); ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => $siteBase . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Projets', 'item' => $siteBase . '/projets'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $project['title'], 'item' => $siteBase . '/projets/' . $project['slug']],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
