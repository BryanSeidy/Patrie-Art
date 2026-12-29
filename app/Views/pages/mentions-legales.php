<?php use App\Core\View; $e = [View::class, 'e']; ?>
<section class="page-head"><div class="container narrow">
  <p class="eyebrow">Légal</p>
  <h1>Mentions légales</h1>
  <?php if (!empty($incomplete)): ?>
    <div class="alert alert-warning" role="note"><p><strong>Page à compléter par l’association.</strong> Restent à fournir : directeur de publication et hébergeur.</p></div>
  <?php endif; ?>
  <h2>Éditeur du site</h2>
  <p>PATRIE ART — association culturelle, fondée en <?= $e($founded) ?>.<br>
  Statut : <?= $e($contactInfo['status_note'] ?? 'Association culturelle basée à Douala.') ?><br>
  Adresse : <?= $e($contactInfo['address'] ?? 'Douala, Cameroun') ?><br>
  Téléphones :
  <?php foreach (($contactInfo['tels'] ?? []) as $tel): ?><a href="tel:<?= $e(str_replace(' ', '', $tel)) ?>"><?= $e($tel) ?></a> · <?php endforeach; ?>
  Contact : <a href="mailto:contact@patrieart.com">contact@patrieart.com</a></p>
  <p>Réseaux officiels :
  <?php if (!empty($contactInfo['facebook'])): ?><a href="<?= $e($contactInfo['facebook']) ?>" rel="noopener">Facebook</a> · <?php endif; ?>
  <?php if (!empty($contactInfo['linkedin'])): ?><a href="<?= $e($contactInfo['linkedin']) ?>" rel="noopener">LinkedIn</a><?php endif; ?>
  </p>
  <h2>Propriété intellectuelle</h2>
  <p>La quasi-totalité des photographies publiées sur ce site est la propriété de PATRIE ART ; chaque image est créditée « Photographie : PATRIE ART ». Les visuels de tiers (affiches, logos de partenaires) sont reproduits avec l’accord de leurs auteurs et sous leur nom. Toute reproduction des photographies est soumise à autorisation préalable.</p>
  <h2>Images de personnes</h2>
  <p>Le site privilégie les plans larges et les scènes de groupe. Si vous apparaissez sur une photographie et souhaitez exercer un droit, écrivez à <a href="mailto:contact@patrieart.com">contact@patrieart.com</a>.</p>
</div></section>
