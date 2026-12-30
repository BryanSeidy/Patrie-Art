<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container split">
    <div>
      <nav class="crumbs" aria-label="Fil d’Ariane"><a href="<?= $b ?>/">Accueil</a> <span aria-hidden="true">›</span> <a href="<?= $b ?>/sengager">S’engager</a> <span aria-hidden="true">›</span> <span aria-current="page"><?= $e($journey['title']) ?></span></nav>
      <p class="detail-return"><a class="return-link" href="<?= $b ?>/sengager">Retour à S’engager</a></p>
      <p class="eyebrow reveal">S’engager</p>
      <h1 class="reveal d1"><?= $e($journey['title']) ?></h1>
      <p class="lead-dark reveal d2"><?= $e($journey['lead']) ?></p>
      <p class="reveal d3"><?= $e($journey['body']) ?></p>
      <p class="actions reveal d3">
        <a class="btn btn-primary btn-arrow" href="<?= $b ?>/contact?type=<?= $e($journey['type']) ?>"><?= $e($journey['cta']) ?></a>
      </p>
      <p class="note">Réponse par email. Vos coordonnées ne servent qu’au traitement de votre demande.</p>
    </div>
    <figure class="photo reveal d1">
      <img src="<?= $b ?><?= $e($journey['image']) ?>" alt="<?= $e($journey['alt']) ?>" width="1200" height="800" loading="lazy">
      <figcaption>Photographie : PATRIE ART</figcaption>
    </figure>
  </div>
</section>
