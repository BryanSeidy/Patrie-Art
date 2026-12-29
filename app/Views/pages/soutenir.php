<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head">
  <div class="container split">
    <div>
      <p class="eyebrow reveal">Nous soutenir</p>
      <h1 class="reveal d1">Aider à transmettre <em>le patrimoine vivant</em></h1>
      <p class="lead-dark reveal d2">Votre soutien finance les ateliers, la formation des jeunes et la diffusion des spectacles de PATRIE ART. Ce site ne traite aucune donnée bancaire : les dons en ligne passent par HelloAsso.</p>
      <?php if ($helloAsso !== ''): ?>
        <p class="actions reveal d3"><a class="btn btn-primary btn-arrow" href="<?= $e($helloAsso) ?>" target="_blank" rel="noopener">Faire un don sur HelloAsso</a></p>
      <?php else: ?>
        <div class="alert alert-info reveal d3" role="note"><p>Le lien de don HelloAsso est en cours de vérification par l’équipe. En attendant, écrivez-nous : nous vous indiquerons comment soutenir nos actions.</p></div>
        <p class="actions reveal d3"><a class="btn btn-primary btn-arrow" href="<?= $b ?>/contact?type=partenariat">Déclarer mon soutien</a></p>
      <?php endif; ?>
    </div>
    <figure class="photo reveal d1">
      <img src="<?= $b ?>/images/Patrimoine.jpg" alt="Spectacle de danse ou de musique sur scène" width="1200" height="800" loading="lazy">
      <figcaption>Photographie : PATRIE ART</figcaption>
    </figure>
  </div>
</section>
<section class="section section-soft">
  <div class="container narrow">
    <h2 class="reveal">À quoi sert votre soutien ?</h2>
    <p class="reveal">Directement à ce que l’association réalise déjà, chiffres à l’appui :</p>
    <ul class="uses reveal">
      <li><strong>Transmettre</strong> — 53 grands ateliers de danse et plus de 3 000 jeunes formés (dossier de présentation).</li>
      <li><strong>Aller à l’école</strong> — 36 établissements scolaires accompagnés au Cameroun et en France.</li>
      <li><strong>Faire vivre la scène</strong> — la Nuit du Patrimoine, plus de 4 000 participants à l’édition de mai 2025 (rapport, mai 2025).</li>
    </ul>
    <p class="actions reveal"><a class="btn btn-secondary btn-arrow" href="<?= $b ?>/contact?type=partenariat">Proposer un autre mode de soutien</a></p>
  </div>
</section>
