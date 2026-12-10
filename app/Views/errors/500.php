<?php use App\Core\View; ?>
<section class="section">
  <div class="container narrow">
    <p class="eyebrow">Erreur technique</p>
    <h1 class="h1-page">Un incident est survenu de notre côté</h1>
    <p>Rien n’a été perdu de votre côté. Réessayez dans quelques minutes ou écrivez-nous à <a href="mailto:contact@patrieart.com">contact@patrieart.com</a>.</p>
    <?php if (!empty($detail)): ?><pre class="debug"><?= View::e($detail) ?></pre><?php endif; ?>
    <p><a class="btn btn-primary" href="<?= $b ?>/">Retour à l’accueil</a></p>
  </div>
</section>
