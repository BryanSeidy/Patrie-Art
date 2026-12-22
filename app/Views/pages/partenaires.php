<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">L’association · Partenaires</p>
    <h1 class="reveal">Nos partenaires confirmés</h1>
    <p class="lead-dark reveal d1">Seuls les partenaires confirmés par plusieurs sources de l’association sont présentés ici.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <ul class="partner-cards partner-cards-lg">
      <?php foreach ($partners as $p): ?>
        <li class="partner-card reveal">
          <img src="<?= $b ?><?= $e($p['logo']) ?>" alt="<?= $e($p['alt']) ?>" height="80" loading="lazy">
          <strong><?= $e($p['name']) ?></strong><span><?= $e($p['note']) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="reveal">
      <h2>Partenaires cités dans nos rapports</h2>
      <p>Le rapport de la Nuit du Patrimoine acte 9 (mai 2025) cite aussi : la Mairie de Douala, la Chefferie supérieure du canton de Deido, les Brasseries du Cameroun et le Port autonome de Douala. Nous compléterons cette page au fur et à mesure des confirmations.</p>
      <p class="actions"><a class="btn btn-primary btn-arrow" href="<?= $b ?>/contact?type=partenariat">Proposer un partenariat</a></p>
    </div>
  </div>
</section>
