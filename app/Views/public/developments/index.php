<?php /** @var array $developments */ ?>
<section class="py-5 bg-soft">
  <div class="container">
    <h1 class="h2 mb-4">Desarrollos</h1>
    <p class="text-secondary col-lg-8 mb-5">Portafolio de torres, residenciales y complejos — visión integral por ciudad.</p>
    <div class="row g-4">
      <?php foreach ($developments as $d): ?>
      <div class="col-md-6">
        <a class="text-decoration-none text-dark" href="<?= e(url('/desarrollos/' . rawurlencode($d['slug']))) ?>">
          <article class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
            <?php if (!empty($d['cover_image'])): ?>
            <img src="<?= e(upload_url($d['cover_image'])) ?>" class="w-100" alt="" loading="lazy" style="height:240px;object-fit:cover">
            <?php else: ?>
            <div class="bg-soft" style="height:240px"></div>
            <?php endif; ?>
            <div class="card-body">
              <span class="badge bg-light text-secondary border mb-2"><?= e($d['type'] ?? '') ?></span>
              <h2 class="h4"><?= e($d['title']) ?></h2>
              <p class="text-secondary mb-0"><?= e($d['city'] ?? '') ?> · <?= e($d['location'] ?? '') ?></p>
            </div>
          </article>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
