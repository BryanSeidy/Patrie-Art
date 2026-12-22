<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">Événements</p>
    <h1 class="reveal">Agenda et archives</h1>
    <p class="lead-dark reveal d1">Les prochaines éditions annoncées et les événements passés, documentés par l’association.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="cards-grid">
      <?php foreach ($events as $i => $event): $cardIndex = $i; $card = ['href' => '/evenements/' . $event['slug'], 'image' => $event['image'], 'alt' => $event['alt'], 'title' => $event['title'], 'text' => $event['excerpt'], 'meta' => $event['when'] . ' · ' . $event['where'], 'badge' => $event['kind'] === 'passe' ? 'Édition passée' : 'Annoncé']; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
    <p class="note reveal">Les dates des éditions à venir sont publiées ici dès leur confirmation.</p>
  </div>
</section>
