<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">Galerie</p>
    <h1 class="reveal">Nos photographies</h1>
    <p class="lead-dark reveal d1">La quasi-totalité de ces images appartient à l’association. Cliquez sur une photographie pour l’agrandir.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="cards-grid">
      <?php foreach ($albums as $i => $album): $cardIndex = $i; $card = ['href' => '/galerie/' . $album['slug'], 'image' => $album['cover'], 'alt' => $album['alt'], 'title' => $album['title'], 'text' => $album['intro'], 'meta' => count($album['photos']) . ' photographies']; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
  </div>
</section>
