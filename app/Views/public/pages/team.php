<?php /** @var array $members */ ?>
<section class="py-5 bg-soft">
  <div class="container">
    <h1 class="h2 mb-2">Conocer al equipo</h1>
    <p class="text-secondary col-lg-8 mb-5">Profesionales que lideran cada etapa del desarrollo.</p>
    <div class="row g-4">
      <?php foreach ($members as $m): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          <?php if (!empty($m['photo'])): ?>
          <img src="<?= e(upload_url($m['photo'])) ?>" class="w-100" alt="" loading="lazy" style="height:280px;object-fit:cover">
          <?php else: ?>
          <div class="bg-light d-flex align-items-center justify-content-center text-secondary" style="height:280px">Foto</div>
          <?php endif; ?>
          <div class="card-body">
            <h2 class="h5 mb-0"><?= e($m['name']) ?></h2>
            <p class="small text-accent mb-2"><?= e($m['role_title'] ?? '') ?></p>
            <p class="small text-secondary"><?= e($m['bio'] ?? '') ?></p>
            <div class="d-flex gap-2 mt-2">
              <?php if (!empty($m['linkedin_url'])): ?>
              <a class="small" href="<?= e($m['linkedin_url']) ?>" target="_blank" rel="noopener">LinkedIn</a>
              <?php endif; ?>
              <?php if (!empty($m['email'])): ?>
              <a class="small" href="mailto:<?= e($m['email']) ?>">Email</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
