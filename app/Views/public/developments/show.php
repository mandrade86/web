<?php /** @var array $development */ ?>
<section class="py-5">
  <div class="container">
    <?php if (!empty($development['cover_image'])): ?>
    <div class="ratio ratio-21x9 rounded-4 overflow-hidden mb-4" style="max-height:380px">
      <img src="<?= e(upload_url($development['cover_image'])) ?>" class="object-fit-cover" alt="" loading="lazy">
    </div>
    <?php endif; ?>
    <p class="lares-section-title"><?= e($development['type'] ?? '') ?> · <?= e($development['status'] ?? '') ?></p>
    <h1 class="h2"><?= e($development['title']) ?></h1>
    <p class="text-secondary"><?= e($development['location'] ?? '') ?>, <?= e($development['city'] ?? '') ?></p>
    <div class="col-lg-10 mx-auto py-4">
      <?= $development['description'] ?? '' ?>
    </div>
  </div>
</section>
