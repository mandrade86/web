<?php /** @var ?array $page */ ?>
<section class="py-5">
  <div class="container">
    <?php if (!empty($page['hero_image'])): ?>
    <div class="ratio ratio-21x9 rounded-4 overflow-hidden mb-5" style="max-height:360px">
      <img src="<?= e(upload_url($page['hero_image'])) ?>" class="object-fit-cover" alt="" loading="lazy">
    </div>
    <?php endif; ?>
    <h1 class="h2 mb-4"><?= e($page['title'] ?? 'Nosotros') ?></h1>
    <div class="row g-5">
      <div class="col-lg-6">
        <h2 class="h5 text-accent">Historia</h2>
        <div class="text-secondary"><?= $page['history'] ?? '' ?></div>
      </div>
      <div class="col-lg-6">
        <h2 class="h5 text-accent">Misión</h2>
        <div class="text-secondary mb-4"><?= $page['mission'] ?? '' ?></div>
        <h2 class="h5 text-accent">Visión</h2>
        <div class="text-secondary mb-4"><?= $page['vision'] ?? '' ?></div>
        <h2 class="h5 text-accent">Valores</h2>
        <div class="text-secondary"><?= $page['values_text'] ?? '' ?></div>
      </div>
    </div>
    <div class="mt-5 pt-4 border-top">
      <?= $page['body'] ?? '' ?>
    </div>
  </div>
</section>
