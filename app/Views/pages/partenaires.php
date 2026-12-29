<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">L’association · Partenaires</p>
    <h1 class="reveal">Ils nous accompagnent</h1>
    <p class="lead-dark reveal d1">La validation des logos partenaires est en cours : nous les affichons ici dès leur accord d’usage confirmé. En attendant, voici les partenaires cités dans nos documents officiels.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php if ($partners): ?>
      <ul class="partner-cards partner-cards-lg">
        <?php foreach ($partners as $p): ?>
          <li class="partner-card reveal">
            <img src="<?= $b ?><?= $e($p['logo']) ?>" alt="<?= $e($p['alt']) ?>" height="80" loading="lazy">
            <strong><?= $e($p['name']) ?></strong><span><?= $e($p['note']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="empty-state reveal">Les logos de nos partenaires seront affichés ici dès validation de leur usage et de leur visuel.</p>
    <?php endif; ?>
    <div class="reveal">
      <h2>Partenaires cités dans nos documents officiels</h2>
      <p>Le rapport de la Nuit du Patrimoine (mai 2025) cite l’Institut français du Cameroun, la Fondation SGMC, la Mairie de Douala, la Chefferie supérieure du canton de Deido, les Brasseries du Cameroun et le Port autonome de Douala. Le dossier de présentation mentionne aussi le Ministère des Arts et de la Culture.</p>
      <p class="actions"><a class="btn btn-primary btn-arrow" href="<?= $b ?>/contact?type=partenariat">Proposer un partenariat</a></p>
    </div>
  </div>
</section>
