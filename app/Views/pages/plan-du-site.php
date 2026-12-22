<?php use App\Core\View; $e = [View::class, 'e']; $links = [
    'Découvrir' => [['/association', 'L’association'], ['/association/histoire', 'Notre histoire'], ['/association/partenaires', 'Nos partenaires']],
    'Nos actions et projets' => [['/actions', 'Nos actions'], ['/projets', 'Nos projets'], ['/evenements', 'Événements']],
    'Médias et informations' => [['/galerie', 'Galerie photos'], ['/actualites', 'Actualités']],
    'Participer' => [['/sengager', 'S’engager'], ['/soutenir', 'Nous soutenir'], ['/contact', 'Contact']],
    'Légal' => [['/mentions-legales', 'Mentions légales'], ['/confidentialite', 'Politique de confidentialité'], ['/plan-du-site', 'Plan du site']],
]; ?>
<section class="page-head"><div class="container narrow">
  <p class="eyebrow">Navigation</p>
  <h1>Plan du site</h1>
  <?php foreach ($links as $title => $items): ?>
    <h2><?= $e($title) ?></h2>
    <ul class="plan-list">
      <?php foreach ($items as [$href, $label]): ?><li><a href="<?= $b ?><?= $e($href) ?>"><?= $e($label) ?></a></li><?php endforeach; ?>
    </ul>
  <?php endforeach; ?>
</div></section>
