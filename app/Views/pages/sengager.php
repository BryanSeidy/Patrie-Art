<?php use App\Core\View; $e = [View::class, 'e']; $doors = [
    ['slug' => 'participer', 'title' => 'Participer à un atelier', 'text' => 'Inscription à un atelier de danse ou de percussions, ou à un événement.', 'img' => '/images/Ateliers.jpg', 'alt' => 'Atelier artistique de PATRIE ART'],
    ['slug' => 'benevole', 'title' => 'Devenir bénévole', 'text' => 'Accompagner l’organisation des événements et des ateliers.', 'img' => '/images/Debut.jpg', 'alt' => 'Événement de PATRIE ART en espace public'],
    ['slug' => 'artiste', 'title' => 'Artistes et compagnies', 'text' => 'Proposer une candidature, une prestation ou une collaboration artistique.', 'img' => '/images/Spectacle.jpg', 'alt' => 'Spectacle de danse sur scène'],
    ['slug' => 'ecole', 'title' => 'Écoles et établissements', 'text' => 'Demander une intervention culturelle dans votre établissement.', 'img' => '/images/conference.jpg', 'alt' => 'Événement de PATRIE ART en espace public'],
    ['slug' => 'partenaire', 'title' => 'Partenaires et soutiens', 'text' => 'Entreprises, institutions et mécènes : construisons un partenariat.', 'img' => '/images/Debut.jpg', 'alt' => 'Événement de PATRIE ART en espace public'],
    ['slug' => 'soutenir', 'title' => 'Nous soutenir', 'text' => 'Dons HelloAsso et autres formes de soutien à nos actions.', 'img' => '/images/Patrimoine.jpg', 'alt' => 'Spectacle de danse ou de musique sur scène'],
]; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">S’engager</p>
    <h1 class="reveal">À vous de jouer</h1>
    <p class="lead-dark reveal d1">Choisissez ce qui vous amène : chaque formulaire arrive directement dans la bonne boîte de l’équipe.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="cards-grid">
      <?php foreach ($doors as $i => $door): $cardIndex = $i; $card = ['href' => '/sengager/' . $door['slug'], 'image' => $door['img'], 'alt' => $door['alt'], 'title' => $door['title'], 'text' => $door['text']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
  </div>
</section>
