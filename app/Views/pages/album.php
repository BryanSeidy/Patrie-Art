<?php use App\Core\View; $e = [View::class, 'e']; ?>
<nav class="container crumbs" aria-label="Fil d’Ariane"><a href="<?= $b ?>/">Accueil</a> <span aria-hidden="true">›</span> <a href="<?= $b ?>/galerie">Galerie</a> <span aria-hidden="true">›</span> <span aria-current="page"><?= $e($album['title']) ?></span></nav>
<div class="container detail-return"><a class="return-link" href="<?= $b ?>/galerie">Retour à la galerie</a></div>
<section class="page-head">
  <div class="container">
    <h1 class="reveal"><?= $e($album['title']) ?></h1>
    <p class="lead-dark reveal d1"><?= $e($album['intro']) ?></p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="album-grid" data-lightbox-group>
      <?php foreach ($album['photos'] as $i => $photo): ?>
        <button type="button" class="album-item reveal" data-full="<?= $b ?><?= $e($photo['src']) ?>" data-caption="<?= $e($photo['credit']) ?>" aria-label="Agrandir la photographie <?= $i + 1 ?> sur <?= count($album['photos']) ?>">
          <img src="<?= $b ?><?= $e($photo['src']) ?>" alt="<?= $e($photo['alt']) ?>" width="800" height="600" loading="lazy">
        </button>
      <?php endforeach; ?>
    </div>
    <p class="note reveal">Photographies : PATRIE ART. Les affiches sont présentées comme documents d’archive.</p>
    <p class="actions reveal"><a class="link-arrow" href="<?= $b ?>/galerie">Tous les albums</a></p>
  </div>
</section>
