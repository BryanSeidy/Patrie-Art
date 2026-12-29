<?php
use App\Core\View;
$e = [View::class, 'e'];
$val = static fn (string $k): string => (string) ($values[$k] ?? '');
$err = static fn (string $k): ?string => $errors[$k] ?? null;
?>
<section class="section">
  <div class="container narrow">
    <p class="eyebrow">Contact</p>
    <h1 class="h1-page">Écrivez-nous</h1>
    <p class="lead-dark">Dites-nous ce qui vous amène : l’équipe vous répond par email. Les champs marqués d’un astérisque sont obligatoires.</p>
    <?php if (!empty($contactInfo)): ?>
      <div class="contact-coords reveal" role="note">
        <p><strong>Par téléphone :</strong>
        <?php foreach ($contactInfo['tels'] as $tel): ?><a href="tel:<?= $e(str_replace(' ', '', $tel)) ?>"><?= $e($tel) ?></a> · <?php endforeach; ?>
        </p>
        <p><strong>Adresse :</strong> <?= $e($contactInfo['address']) ?></p>
      </div>
    <?php endif; ?>

    <?php if (!empty($failure)): ?>
      <div class="alert alert-error" role="alert"><strong>Message non envoyé.</strong> <?= $e($failure) ?></div>
    <?php elseif ($errors): ?>
      <div class="alert alert-error" role="alert" tabindex="-1" id="form-errors"><strong>Quelques champs sont à corriger.</strong> Les messages sont indiqués à côté de chaque champ.</div>
    <?php endif; ?>

    <form class="form" method="post" action="<?= $b ?>/contact" novalidate>
      <input type="hidden" name="_csrf" value="<?= $e($csrf) ?>">
      <div class="hp" aria-hidden="true"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <div class="field">
        <label for="type">Votre demande *</label>
        <select id="type" name="type" required<?= $err('type') ? ' aria-invalid="true" aria-describedby="type-err"' : '' ?>>
          <?php foreach ($types as $k => $label): ?>
            <option value="<?= $e($k) ?>"<?= ($val('type') !== '' ? $val('type') : $type) === $k ? ' selected' : '' ?>><?= $e($label) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if ($err('type')): ?><p class="field-error" id="type-err"><?= $e($err('type')) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="name">Votre nom *</label>
        <input id="name" name="name" type="text" autocomplete="name" maxlength="120" required value="<?= $e($val('name')) ?>"<?= $err('name') ? ' aria-invalid="true" aria-describedby="name-err"' : '' ?>>
        <?php if ($err('name')): ?><p class="field-error" id="name-err"><?= $e($err('name')) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="email">Votre email *</label>
        <input id="email" name="email" type="email" inputmode="email" autocomplete="email" maxlength="254" required value="<?= $e($val('email')) ?>" aria-describedby="email-help<?= $err('email') ? ' email-err' : '' ?>"<?= $err('email') ? ' aria-invalid="true"' : '' ?>>
        <p class="field-help" id="email-help">C’est à cette adresse que nous vous répondrons.</p>
        <?php if ($err('email')): ?><p class="field-error" id="email-err"><?= $e($err('email')) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="subject">Objet *</label>
        <input id="subject" name="subject" type="text" maxlength="160" required value="<?= $e($val('subject')) ?>"<?= $err('subject') ? ' aria-invalid="true" aria-describedby="subject-err"' : '' ?>>
        <?php if ($err('subject')): ?><p class="field-error" id="subject-err"><?= $e($err('subject')) ?></p><?php endif; ?>
      </div>

      <div class="field">
        <label for="message">Votre message *</label>
        <textarea id="message" name="message" rows="7" maxlength="5000" required<?= $err('message') ? ' aria-invalid="true" aria-describedby="message-err"' : '' ?>><?= $e($val('message')) ?></textarea>
        <?php if ($err('message')): ?><p class="field-error" id="message-err"><?= $e($err('message')) ?></p><?php endif; ?>
      </div>

      <div class="field field-check">
        <input id="consent" name="consent" type="checkbox" value="1"<?= $val('consent') === '1' ? ' checked' : '' ?><?= $err('consent') ? ' aria-invalid="true" aria-describedby="consent-err"' : '' ?>>
        <label for="consent">J’accepte que PATRIE ART utilise ces informations pour me répondre. *</label>
        <?php if ($err('consent')): ?><p class="field-error" id="consent-err"><?= $e($err('consent')) ?></p><?php endif; ?>
      </div>

      <button class="btn btn-primary btn-block" type="submit">Envoyer mon message</button>
    </form>
  </div>
</section>
