<?php
use App\Core\View;
$e = [View::class, 'e'];
?>
<section class="hero hero-home">
  <div class="hero-media" aria-hidden="true">
    <img class="hero-poster" src="<?= $b ?>/images/Spectacle.jpg" alt="" width="1080" height="810" fetchpriority="high">
    <video class="hero-video" muted loop playsinline preload="none" data-src="<?= $b ?>/videos/background_dance1.mp4" poster="<?= $b ?>/images/Spectacle.jpg" tabindex="-1"></video>
  </div>
  <div class="container hero-inner">
    <p class="eyebrow reveal">Douala, Cameroun · Depuis <?= $e($founded) ?></p>
    <h1 class="reveal d1">Faire vivre l’<em>âme culturelle</em> du Cameroun</h1>
    <p class="lead reveal d2">PATRIE ART transmet le patrimoine camerounais par la danse, l’éducation et la création — avec les jeunes, les artistes et les institutions.</p>
    <div class="actions reveal d3">
      <a class="btn btn-primary btn-arrow" href="<?= $b ?>/projets">Découvrir nos projets</a>
      <a class="btn btn-light btn-arrow" href="<?= $b ?>/galerie">Voir la galerie</a>
    </div>
  </div>
  <p class="hero-cue" aria-hidden="true"><span>Découvrir</span><span class="hero-cue-line"></span></p>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <span>Danse traditionnelle · Transmission · Patrimoine vivant · Création · Éducation · </span>
    <span>Danse traditionnelle · Transmission · Patrimoine vivant · Création · Éducation · </span>
  </div>
</div>

<section class="section" id="mission" aria-labelledby="mission-titre">
  <div class="container split">
    <div class="reveal">
      <p class="eyebrow"><span class="chapter-num" aria-hidden="true">01</span> — Notre mission</p>
      <h2 id="mission-titre">Ensemble, construire une identité camerounaise</h2>
      <p>Depuis <?= $e($founded) ?>, PATRIE ART préserve et valorise le patrimoine culturel du Cameroun et le transmet aux nouvelles générations : danse traditionnelle, percussions, langues et histoire des peuples.</p>
      <ul class="values" aria-label="Nos valeurs">
        <li>Intégrité</li><li>Partage</li><li>Travail</li>
      </ul>
      <p class="actions"><a class="link-arrow" href="<?= $b ?>/association">Mieux connaître l’association</a></p>
    </div>
    <div class="diptych reveal d1">
      <figure class="photo diptych-main">
        <img src="<?= $b ?>/images/Patrimoine.jpg" alt="Spectacle de danse ou de musique sur scène" width="1200" height="800" loading="lazy">
        <figcaption>Sur scène · Photographie : PATRIE ART</figcaption>
      </figure>
      <figure class="photo diptych-small">
        <img src="<?= $b ?>/images/Ateliers.jpg" alt="Atelier artistique de PATRIE ART" width="756" height="1008" loading="lazy">
      </figure>
      <p class="diptych-badge"><strong><?= $e($years) ?> ans</strong><span>d’activité culturelle</span></p>
    </div>
  </div>
</section>

<section class="section section-soft" aria-labelledby="portes-titre">
  <div class="container">
    <p class="eyebrow reveal"><span class="chapter-num" aria-hidden="true">02</span> — Trois portes d’entrée</p>
    <h2 id="portes-titre" class="reveal d1">Participer, soutenir, collaborer</h2>
    <div class="doors">
      <a class="door reveal" href="<?= $b ?>/sengager">
        <span class="door-img"><img src="<?= $b ?>/images/Sessions%20de%20dance.jpg" alt="Danseuse pendant une session de danse" width="581" height="1032" loading="lazy"></span>
        <span class="door-title">Participer <span aria-hidden="true">→</span></span>
        <span class="door-text">Ateliers, événements, bénévolat : trouvez votre place dans l’aventure.</span>
      </a>
      <a class="door reveal d1" href="<?= $b ?>/soutenir">
        <span class="door-img"><img src="<?= $b ?>/images/conference.jpg" alt="Événement de PATRIE ART en espace public" width="1200" height="800" loading="lazy"></span>
        <span class="door-title">Soutenir <span aria-hidden="true">→</span></span>
        <span class="door-text">Chaque soutien aide à transmettre le patrimoine aux jeunes générations.</span>
      </a>
      <a class="door reveal d2" href="<?= $b ?>/contact?type=partenariat">
        <span class="door-img"><img src="<?= $b ?>/images/Debut.jpg" alt="Événement de PATRIE ART en espace public" width="1200" height="800" loading="lazy"></span>
        <span class="door-title">Collaborer <span aria-hidden="true">→</span></span>
        <span class="door-text">Écoles, artistes, institutions, entreprises : construisons ensemble.</span>
      </a>
    </div>
  </div>
</section>

<section class="section" id="axes" aria-labelledby="axes-titre">
  <div class="container">
    <p class="eyebrow reveal"><span class="chapter-num" aria-hidden="true">03</span> — Nos actions</p>
    <h2 id="axes-titre" class="reveal d1">Cinq façons de transmettre</h2>
    <ul class="axe-rows">
      <?php foreach ($axes as $i => $axe): ?>
        <li class="reveal">
          <a class="axe-row" href="<?= $b ?>/actions/<?= $e($axe['slug']) ?>">
            <span class="axe-num" aria-hidden="true"><?= $i + 1 ?></span>
            <span class="axe-row-main">
              <span class="axe-row-title"><?= $e($axe['title']) ?></span>
              <span class="axe-row-text"><?= $e($axe['text']) ?></span>
            </span>
            <span class="axe-row-arrow" aria-hidden="true">→</span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section section-dark section-feature" id="ndp" aria-labelledby="ndp-titre">
  <div class="container split split-reverse">
    <figure class="photo reveal">
      <img src="<?= $b ?>/images/Nuit_du_patrimoine_8.webp" alt="Public et artistes pendant la Nuit du Patrimoine" width="1200" height="800" loading="lazy">
      <figcaption>La Nuit du Patrimoine · Photographie : PATRIE ART</figcaption>
    </figure>
    <div class="reveal d1">
      <p class="eyebrow"><span class="chapter-num" aria-hidden="true">04</span> — Événement phare · Projet à la une</p>
      <h2 id="ndp-titre">La Nuit du Patrimoine</h2>
      <p>Spectacles, conférences et masterclasses autour du patrimoine vivant. L’édition de mai 2025, du 5 au 10 mai, a rassemblé plus de 40 artistes et groupes sur sept sites, avec pour thème les chefferies traditionnelles.</p>
      <ul class="fact-chips">
        <li>5-10 mai 2025</li><li>7 sites</li><li>40+ artistes et groupes</li><li>4 000+ participants</li>
      </ul>
      <p class="actions">
        <a class="btn btn-light btn-arrow" href="<?= $b ?>/projets/nuit-du-patrimoine">Lire la fiche du projet</a>
        <a class="btn btn-ghost-light btn-arrow" href="<?= $b ?>/evenements/nuit-du-patrimoine-2025">Voir l’édition 2025</a>
      </p>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="projets-titre">
  <div class="container">
    <p class="eyebrow reveal"><span class="chapter-num" aria-hidden="true">05</span> — À la une</p>
    <h2 id="projets-titre" class="reveal d1">Des projets qui vivent</h2>
    <div class="cards-grid">
      <?php foreach ($projects as $i => $project): $cardIndex = $i; $card = ['href' => '/projets/' . $project['slug'], 'image' => $project['image'], 'alt' => $project['alt'], 'title' => $project['title'], 'text' => $project['excerpt'], 'badge' => $project['status']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
    <p class="actions reveal"><a class="link-arrow" href="<?= $b ?>/projets">Tous nos projets</a></p>
  </div>
</section>

<figure class="full-scene reveal">
  <img src="<?= $b ?>/images/Debut.jpg" alt="Événement de PATRIE ART en espace public" width="1600" height="1067" loading="lazy">
  <figcaption class="scene-caption">
    <span class="scene-caption-kicker">05 — En images</span>
    <span class="scene-caption-title">La danse, la scène, les ateliers</span>
    <span class="scene-caption-meta">Photographie : PATRIE ART</span>
  </figcaption>
</figure>
<section class="section section-soft" aria-labelledby="mosaique-titre">
  <div class="container">
    <p class="eyebrow reveal"><span class="chapter-num" aria-hidden="true">05</span> — En images</p>
    <h2 id="mosaique-titre" class="reveal d1">Six regards sur notre travail</h2>
    <div class="mosaic" data-lightbox-group>
      <?php foreach ($gallery as $i => $photo): ?>
        <button type="button" class="mosaic-item reveal span-<?= ($i % 3) + 1 ?>" data-full="<?= $b ?><?= $e($photo['src']) ?>" data-caption="<?= $e($photo['caption'] . ' · Photographie : PATRIE ART') ?>" aria-label="Agrandir la photographie : <?= $e($photo['caption']) ?>">
          <img src="<?= $b ?><?= $e($photo['src']) ?>" alt="<?= $e($photo['alt']) ?>" width="800" height="600" loading="lazy">
          <span class="mosaic-caption"><?= $e($photo['caption']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
    <p class="actions reveal"><a class="link-arrow" href="<?= $b ?>/galerie">Ouvrir la galerie complète</a></p>
  </div>
</section>

<section class="section" id="chiffres" aria-labelledby="chiffres-titre">
  <div class="container">
    <p class="eyebrow reveal"><span class="chapter-num" aria-hidden="true">06</span> — En quelques chiffres</p>
    <h2 id="chiffres-titre" class="reveal d1">Une action qui dure depuis <?= $e($years) ?> ans</h2>
    <ul class="stats">
      <?php foreach ($indicators as $s): ?>
        <li class="stat reveal">
          <span class="stat-value" data-count="<?= (int) ($s['count'] ?? 0) ?>" data-suffix="<?= $e($s['suffix'] ?? '') ?>" aria-label="<?= $e($s['value']) ?>"><?= $e($s['value']) ?></span>
          <span class="stat-label"><?= $e($s['label']) ?></span>
          <span class="stat-source">Source : <?= $e($s['source']) ?> · <?= $e($s['date'] ?? '') ?></span>
        </li>
      <?php endforeach; ?>
      <li class="stat reveal">
        <span class="stat-value"><?= $e($years) ?> ans</span>
        <span class="stat-label">d’activité culturelle</span>
        <span class="stat-source">Depuis <?= $e($founded) ?></span>
      </li>
    </ul>
    <p class="note reveal">Chiffres déclarés par l’association. Les sources sont indiquées sous chaque valeur.</p>
  </div>
</section>

<section class="section section-soft" id="partenaires" aria-labelledby="partenaires-titre">
  <div class="container">
    <p class="eyebrow reveal">Ils nous accompagnent</p>
    <h2 id="partenaires-titre" class="reveal d1">Nos partenaires</h2>
    <?php if ($partners): ?>
      <ul class="partner-cards">
        <?php foreach ($partners as $p): ?>
          <li class="partner-card reveal">
            <img src="<?= $b ?><?= $e($p['logo']) ?>" alt="<?= $e($p['alt']) ?>" height="64" loading="lazy">
            <strong><?= $e($p['name']) ?></strong>
            <span><?= $e($p['note']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="empty-state reveal">Validation des logos partenaires en cours — ils seront affichés ici dès accord confirmé.</p>
    <?php endif; ?>
    <p class="actions reveal"><a class="link-arrow" href="<?= $b ?>/association/partenaires">Tous nos partenaires</a></p>
  </div>
</section>

<section class="section" aria-labelledby="actus-titre">
  <div class="container">
    <p class="eyebrow reveal">Actualités</p>
    <h2 id="actus-titre" class="reveal d1">La vie de l’association</h2>
    <div class="cards-grid">
      <?php foreach ($news as $i => $article): $cardIndex = $i; $card = ['href' => '/actualites/' . $article['slug'], 'image' => $article['image'], 'alt' => $article['alt'], 'title' => $article['title'], 'text' => $article['lead'], 'meta' => $article['date']]; require __DIR__ . '/../partials/media-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<section class="section cta-band">
  <div class="container cta-inner">
    <div class="reveal">
      <h2>Participer, soutenir, collaborer</h2>
      <p>Vous êtes parent, école, artiste, entreprise ou institution ? Dites-nous ce qui vous amène, nous vous répondons par email.</p>
    </div>
    <div class="actions reveal d1">
      <a class="btn btn-primary btn-arrow" href="<?= $b ?>/contact?type=inscription">M’inscrire</a>
      <a class="btn btn-secondary btn-arrow" href="<?= $b ?>/contact?type=ecole">Pour une école</a>
      <a class="btn btn-secondary btn-arrow" href="<?= $b ?>/soutenir">Nous soutenir</a>
    </div>
  </div>
</section>
<script type="application/ld+json">
<?php
$siteUrl = rtrim((string) \App\Core\Config::get('app.url', ''), '/') . '/';
$info = \App\Domain\SiteContent::contactInfo();
$sameAs = array_values(array_filter([$info['facebook'] ?? '', $info['linkedin'] ?? '']));
$ngo = [
    '@context' => 'https://schema.org',
    '@type' => 'NGO',
    'name' => 'PATRIE ART',
    'alternateName' => ['Patrie Art', 'Patrie’Art'],
    'url' => $siteUrl,
    'foundingDate' => (string) $founded,
    'email' => 'contact@patrieart.com',
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Douala', 'addressCountry' => 'CM'],
    'slogan' => 'Ensemble construisons une identité camerounaise',
];
if ($sameAs !== []) {
    $ngo['sameAs'] = $sameAs;
}
echo json_encode($ngo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
?>
</script>
