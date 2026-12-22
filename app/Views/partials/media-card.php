<?php use App\Core\View; $e = [View::class, 'e']; ?>
<article class="media-card reveal d<?= min(3, (int) ($cardIndex ?? 0)) ?>">
  <a class="media-card-link" href="<?= $b ?><?= $e($card['href']) ?>" aria-label="<?= $e($card['title']) ?>">
    <span class="media-frame">
      <img src="<?= $b ?><?= $e($card['image']) ?>" alt="<?= $e($card['alt'] ?? '') ?>" width="800" height="533" loading="lazy">
      <?php if (!empty($card['badge'])): ?><span class="badge"><?= $e($card['badge']) ?></span><?php endif; ?>
      <span class="media-arrow" aria-hidden="true">→</span>
    </span>
    <span class="media-card-body">
      <?php if (!empty($card['meta'])): ?><span class="media-meta"><?= $e($card['meta']) ?></span><?php endif; ?>
      <span class="media-title"><?= $e($card['title']) ?></span>
      <?php if (!empty($card['text'])): ?><span class="media-text"><?= $e($card['text']) ?></span><?php endif; ?>
    </span>
  </a>
</article>
