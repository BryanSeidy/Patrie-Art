<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">Nos actions</p>
    <h1 class="reveal">Cinq façons de transmettre</h1>
    <p class="lead-dark reveal d1">Éducation, formation artistique, création, engagement social et coopération internationale : les cinq axes de PATRIE ART.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="cards-grid">
      <?php foreach ($axes as $i => $axe): $cardIndex = $i; $card = ['href' => '/actions/' . $axe['slug'], 'image' => $axe['image'], 'alt' => $axe['alt'], 'title' => $axe['title'], 'text' => $axe['text']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
  </div>
</section>
