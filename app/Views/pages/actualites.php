<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">Actualités</p>
    <h1 class="reveal">La vie de l’association</h1>
    <p class="lead-dark reveal d1">Rapports, projets et annonces — toujours avec leur source.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="cards-grid">
      <?php foreach ($news as $i => $article): $cardIndex = $i; $card = ['href' => '/actualites/' . $article['slug'], 'image' => $article['image'], 'alt' => $article['alt'], 'title' => $article['title'], 'text' => $article['lead'], 'meta' => $article['date']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
  </div>
</section>
