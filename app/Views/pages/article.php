<?php use App\Core\View; $e = [View::class, 'e']; ?>
<article>
  <nav class="container crumbs" aria-label="Fil d’Ariane"><a href="<?= $b ?>/">Accueil</a> <span aria-hidden="true">›</span> <a href="<?= $b ?>/actualites">Actualités</a> <span aria-hidden="true">›</span> <span aria-current="page"><?= $e($article['title']) ?></span></nav>
  <div class="container detail-return"><a class="return-link" href="<?= $b ?>/actualites">Toutes les actualités</a></div>
  <section class="detail-hero">
    <div class="container narrow">
      <p class="eyebrow reveal"><?= $e($article['date']) ?></p>
      <h1 class="reveal d1"><?= $e($article['title']) ?></h1>
      <p class="lead-dark reveal d2"><?= $e($article['lead']) ?></p>
      <figure class="photo reveal d2">
        <img src="<?= $b ?><?= $e($article['image']) ?>" alt="<?= $e($article['alt']) ?>" width="1200" height="800" loading="lazy">
        <figcaption>Photographie : PATRIE ART</figcaption>
      </figure>
      <?php foreach ($article['text'] as $para): ?><p class="reveal"><?= $e($para) ?></p><?php endforeach; ?>
      <p class="note">Source : <?= $e($article['source']) ?></p>
      <p class="actions"><a class="link-arrow" href="<?= $b ?>/actualites">Toutes les actualités</a></p>
    </div>
  </section>
</article>
<script type="application/ld+json">
<?= json_encode(['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $article['title'], 'description' => $article['lead'], 'author' => ['@type' => 'NGO', 'name' => 'PATRIE ART'], 'publisher' => ['@type' => 'NGO', 'name' => 'PATRIE ART']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
<?php $siteBase = rtrim((string) \App\Core\Config::get('app.url', ''), '/'); ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => $siteBase . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Actualités', 'item' => $siteBase . '/actualites'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $article['title'], 'item' => $siteBase . '/actualites/' . $article['slug']],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
