<?php
use App\Core\View;
$e = [View::class, 'e'];
?>
<section class="hero">
  <div class="container hero-inner">
    <p class="eyebrow">Douala, Cameroun · depuis <?= $e($founded) ?></p>
    <h1>Faire vivre l’âme culturelle du Cameroun</h1>
    <p class="lead">PATRIE ART transmet le patrimoine camerounais par la danse, l’éducation et la création, avec les jeunes, les artistes et les institutions.</p>
    <div class="actions">
      <a class="btn btn-primary" href="<?= $b ?>/contact">Nous écrire</a>
      <a class="btn btn-light" href="#mission">Découvrir notre mission</a>
    </div>
  </div>
</section>

<section class="section" id="mission">
  <div class="container split">
    <div>
      <p class="eyebrow">Notre mission</p>
      <h2>Ensemble, construire une identité camerounaise</h2>
      <p>Depuis <?= $e($founded) ?>, PATRIE ART préserve et valorise le patrimoine culturel du Cameroun et le transmet aux nouvelles générations : danse traditionnelle, percussions, langues et histoire des peuples.</p>
      <ul class="values" aria-label="Nos valeurs">
        <li>Intégrité</li><li>Partage</li><li>Travail</li>
      </ul>
    </div>
    <figure class="photo">
      <img src="<?= $b ?>/images/Patrimoine.jpg" alt="Danseurs en costumes traditionnels lors d’un événement de PATRIE ART" width="900" height="600" loading="lazy">
      <figcaption>Photographie : PATRIE ART</figcaption>
    </figure>
  </div>
</section>

<section class="section section-soft" id="actions">
  <div class="container">
    <p class="eyebrow">Nos actions</p>
    <h2>Cinq façons de transmettre</h2>
    <ul class="axes">
      <?php foreach ($axes as $i => $axe): ?>
        <li class="axe">
          <span class="axe-num" aria-hidden="true"><?= $i + 1 ?></span>
          <h3><?= $e($axe['title']) ?></h3>
          <p><?= $e($axe['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section section-dark" id="ndp">
  <div class="container split split-reverse">
    <figure class="photo">
      <img src="<?= $b ?>/images/Nuit_du_patrimoine_8.webp" alt="Public et artistes pendant la Nuit du Patrimoine" width="1200" height="800" loading="lazy">
      <figcaption>La Nuit du Patrimoine · Photographie : PATRIE ART</figcaption>
    </figure>
    <div>
      <p class="eyebrow">Événement phare</p>
      <h2>La Nuit du Patrimoine</h2>
      <p>Spectacles, conférences et masterclasses autour du patrimoine vivant. L’acte 9, du 5 au 10 mai 2025, a rassemblé plus de 40 artistes et groupes sur sept sites, avec pour thème les chefferies traditionnelles.</p>
      <a class="btn btn-light" href="<?= $b ?>/contact?type=presse">Contacter l’équipe</a>
    </div>
  </div>
</section>

<section class="section" id="chiffres">
  <div class="container">
    <p class="eyebrow">En quelques chiffres</p>
    <h2>Une action qui dure depuis <?= $e($years) ?> ans</h2>
    <ul class="stats">
      <?php foreach ($indicators as $s): ?>
        <li class="stat">
          <span class="stat-value"><?= $e($s['value']) ?></span>
          <span class="stat-label"><?= $e($s['label']) ?></span>
          <span class="stat-source">Source : <?= $e($s['source']) ?></span>
        </li>
      <?php endforeach; ?>
      <li class="stat">
        <span class="stat-value"><?= $e($years) ?> ans</span>
        <span class="stat-label">d’activité culturelle</span>
        <span class="stat-source">Depuis <?= $e($founded) ?></span>
      </li>
    </ul>
    <p class="note">Chiffres déclarés par l’association. Les sources sont indiquées sous chaque valeur.</p>
  </div>
</section>

<section class="section section-soft" id="partenaires">
  <div class="container">
    <p class="eyebrow">Ils nous accompagnent</p>
    <h2>Nos partenaires</h2>
    <ul class="logos">
      <?php foreach ($partners as $p): ?>
        <li><img src="<?= $b ?><?= $e($p['logo']) ?>" alt="<?= $e($p['alt']) ?>" height="64" loading="lazy"></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section cta-band">
  <div class="container cta-inner">
    <div>
      <h2>Participer, soutenir, collaborer</h2>
      <p>Vous êtes parent, école, artiste, entreprise ou institution ? Dites-nous ce qui vous amène, nous vous répondons par email.</p>
    </div>
    <div class="actions">
      <a class="btn btn-primary" href="<?= $b ?>/contact?type=inscription">M’inscrire</a>
      <a class="btn btn-secondary" href="<?= $b ?>/contact?type=ecole">Pour une école</a>
      <a class="btn btn-secondary" href="<?= $b ?>/contact?type=partenariat">Devenir partenaire</a>
    </div>
  </div>
</section>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'NGO',
    'name' => 'PATRIE ART',
    'alternateName' => ['Patrie Art', 'Patrie’Art'],
    'url' => rtrim((string) \App\Core\Config::get('app.url', ''), '/') . '/',
    'foundingDate' => (string) $founded,
    'email' => 'contact@patrieart.com',
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Douala', 'addressCountry' => 'CM'],
    'slogan' => 'Ensemble construisons une identité camerounaise',
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
</script>
