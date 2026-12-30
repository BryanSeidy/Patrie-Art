<?php use App\Core\View; $e = [View::class, 'e']; ?>
<nav class="container crumbs" aria-label="Fil d’Ariane"><a href="<?= $b ?>/">Accueil</a> <span aria-hidden="true">›</span> <a href="<?= $b ?>/evenements">Événements</a> <span aria-hidden="true">›</span> <span aria-current="page"><?= $e($event['title']) ?></span></nav>
<div class="container detail-return"><a class="return-link" href="<?= $b ?>/evenements">Tous les événements</a></div>
<section class="detail-hero">
  <div class="container split">
    <div>
      <p class="eyebrow reveal"><?= $event['kind'] === 'passe' ? 'Archive' : 'Annoncé' ?></p>
      <h1 class="reveal d1"><?= $e($event['title']) ?></h1>
      <p class="lead-dark reveal d2"><?= $e($event['excerpt']) ?></p>
      <dl class="facts reveal d3">
        <div><dt>Quand</dt><dd><?= $e($event['when']) ?></dd></div>
        <div><dt>Où</dt><dd><?= $e($event['where']) ?></dd></div>
      </dl>
      <?php if ($event['kind'] !== 'passe'): ?>
        <p class="actions reveal d3"><a class="btn btn-primary btn-arrow" href="<?= $b ?>/contact?type=inscription">Être informé des dates</a></p>
      <?php endif; ?>
      <p class="note">Source : <?= $e($event['source']) ?></p>
    </div>
    <figure class="photo reveal d1">
      <img src="<?= $b ?><?= $e($event['image']) ?>" alt="<?= $e($event['alt']) ?>" width="1200" height="800" loading="lazy">
      <figcaption>Photographie : PATRIE ART</figcaption>
    </figure>
  </div>
</section>
<section class="section">
  <div class="container narrow">
    <h2 class="reveal">Programme</h2>
    <ul class="programme">
      <?php foreach ($event['programme'] as $line): ?><li class="reveal"><?= $e($line) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>
<?php $ld = ['@context' => 'https://schema.org', '@type' => 'Event', 'name' => $event['title'], 'description' => $event['excerpt'], 'organizer' => ['@type' => 'NGO', 'name' => 'PATRIE ART'], 'location' => ['@type' => 'Place', 'name' => $event['where']]]; if ($event['kind'] === 'passe') { $ld['startDate'] = '2025-05-05'; } ?>
<script type="application/ld+json">
<?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
<?php $siteBase = rtrim((string) \App\Core\Config::get('app.url', ''), '/'); ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => $siteBase . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Événements', 'item' => $siteBase . '/evenements'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $event['title'], 'item' => $siteBase . '/evenements/' . $event['slug']],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
