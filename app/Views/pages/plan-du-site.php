<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head"><div class="container narrow">
  <p class="eyebrow">Navigation</p>
  <h1>Plan du site</h1>
  <p class="lead-dark">Toutes les pages publiques, dans l’ordre de lecture du site.</p>
  <ul class="plan-list">
    <?php foreach (($planLinks ?? []) as $href): ?>
      <li><a href="<?= $b ?><?= $e($href) ?>"><?= $e($href === '/' ? 'Accueil' : str_replace('/', ' › ', ltrim($href, '/'))) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <h2>Participer</h2>
  <ul class="plan-list">
    <li><a href="<?= $b ?>/sengager/participer">Participer à un atelier</a></li>
    <li><a href="<?= $b ?>/sengager/benevole">Devenir bénévole</a></li>
    <li><a href="<?= $b ?>/sengager/artiste">Artistes et compagnies</a></li>
    <li><a href="<?= $b ?>/sengager/partenaire">Devenir partenaire</a></li>
    <li><a href="<?= $b ?>/sengager/ecole">Intervention en école</a></li>
    <li><a href="<?= $b ?>/sengager/soutenir">Soutenir l’association</a></li>
  </ul>
</div></section>
