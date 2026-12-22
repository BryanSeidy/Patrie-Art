<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container">
    <p class="eyebrow">L’association · Histoire</p>
    <h1>Notre histoire</h1>
    <p class="lead-dark">Les jalons documentés de PATRIE ART, depuis sa création en <?= $e($founded) ?>. Chaque étape indique sa source.</p>
  </div>
</section>
<section class="section">
  <div class="container narrow">
    <ol class="timeline">
      <?php foreach ($history as $item): ?>
        <li class="timeline-item reveal">
          <span class="timeline-year"><?= $e($item['year']) ?></span>
          <div>
            <h2 class="timeline-title"><?= $e($item['title']) ?></h2>
            <p><?= $e($item['text']) ?></p>
            <p class="note">Source : <?= $e($item['source']) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <p class="actions"><a class="btn btn-primary btn-arrow" href="<?= $b ?>/projets">Découvrir nos projets</a></p>
  </div>
</section>
