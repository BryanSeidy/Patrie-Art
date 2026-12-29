<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow reveal">L’association</p>
    <h1 class="reveal d1">Une identité camerounaise, <em>ensemble</em></h1>
    <p class="lead-dark reveal d2">PATRIE ART est une association culturelle basée à Douala, fondée en <?= $e($founded) ?>. Sa devise : « Ensemble construisons une identité camerounaise ».</p>
  </div>
</section>
<section class="section">
  <div class="container split">
    <figure class="photo reveal">
      <img src="<?= $b ?>/images/Patrimoine.jpg" alt="Spectacle de danse ou de musique sur scène" width="1200" height="800" loading="lazy">
      <figcaption>Sur scène · Photographie : PATRIE ART</figcaption>
    </figure>
    <div class="reveal d1">
      <h2>Notre mission</h2>
      <p>Préserver et valoriser le patrimoine culturel du Cameroun et le transmettre aux nouvelles générations : danse traditionnelle, percussions, langues et histoire des peuples.</p>
      <h2>Notre vision</h2>
      <p>Une jeunesse camerounaise fière de son patrimoine, formée aux métiers des arts et actrice de la création contemporaine.</p>
      <ul class="values" aria-label="Nos valeurs"><li>Intégrité</li><li>Partage</li><li>Travail</li></ul>
      <p class="actions">
        <a class="link-arrow" href="<?= $b ?>/association/histoire">Notre histoire</a>
        <a class="link-arrow" href="<?= $b ?>/association/partenaires">Nos partenaires</a>
      </p>
    </div>
  </div>
</section>
<section class="section section-soft">
  <div class="container">
    <p class="eyebrow reveal">En quelques chiffres</p>
    <h2 class="reveal d1">Des résultats sourcés</h2>
    <ul class="stats">
      <?php foreach ($indicators as $s): ?>
        <li class="stat reveal"><span class="stat-value" data-count="<?= (int) ($s['count'] ?? 0) ?>" data-suffix="<?= $e($s['suffix'] ?? '') ?>" aria-label="<?= $e($s['value']) ?>"><?= $e($s['value']) ?></span><span class="stat-label"><?= $e($s['label']) ?></span><span class="stat-source">Source : <?= $e($s['source']) ?> · <?= $e($s['date'] ?? '') ?></span></li>
      <?php endforeach; ?>
      <li class="stat reveal"><span class="stat-value"><?= $e($years) ?> ans</span><span class="stat-label">d’activité culturelle</span><span class="stat-source">Depuis <?= $e($founded) ?></span></li>
    </ul>
  </div>
</section>
