<?php
/** @var array $projects */
/** @var array $filters */
/** @var array $cities */
/** @var array $states */
/** @var array $types */
?>
<section class="py-5 bg-soft">
  <div class="container">
    <h1 class="h2 mb-4">Proyectos</h1>
    <form class="row g-2 mb-4" method="get" action="<?= e(url('/proyectos')) ?>">
      <div class="col-md-3">
        <select name="city" class="form-select">
          <option value="">Ciudad</option>
          <?php foreach ($cities as $cv): ?>
          <option value="<?= e($cv) ?>" <?= ($filters['city'] ?? '') === $cv ? 'selected' : '' ?>><?= e($cv) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="estado" class="form-select">
          <option value="">Departamento</option>
          <?php foreach ($states as $sv): ?>
          <option value="<?= e($sv) ?>" <?= ($filters['state_region'] ?? '') === $sv ? 'selected' : '' ?>><?= e($sv) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="tipo" class="form-select">
          <option value="">Tipo</option>
          <?php foreach ($types as $tv): ?>
          <option value="<?= e($tv) ?>" <?= ($filters['type'] ?? '') === $tv ? 'selected' : '' ?>><?= e($tv) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-primary w-100 lares-btn" type="submit">Filtrar</button>
      </div>
    </form>
    <div class="row g-4">
      <?php foreach ($projects as $p): ?>
      <div class="col-md-6 col-lg-4">
        <article class="card lares-card-project h-100">
          <?php if (!empty($p['cover_image'])): ?>
          <img src="<?= e(upload_url($p['cover_image'])) ?>" class="card-img-top" alt="" loading="lazy" style="height:220px;object-fit:cover">
          <?php endif; ?>
          <div class="card-body d-flex flex-column">
            <h2 class="h5"><?= e($p['title']) ?></h2>
            <p class="small text-secondary"><?= e($p['location'] ?? '') ?> · <?= e($p['city'] ?? '') ?></p>
            <p class="small flex-grow-1"><?= e(mb_strimwidth(strip_tags((string)($p['short_description'] ?? '')), 0, 140, '…', 'UTF-8')) ?></p>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <?php if (!empty($p['price_from'])): ?>
              <span class="fw-semibold">Desde <?= e(number_format((float)$p['price_from'], 0, '.', ',')) ?> <?= e($p['currency'] ?? 'USD') ?></span>
              <?php endif; ?>
              <span class="badge bg-light text-dark border"><?= e($p['status'] ?? '') ?></span>
            </div>
            <a class="stretched-link fw-semibold mt-2" style="color:var(--lares-accent)" href="<?= e(url('/proyectos/' . rawurlencode($p['slug']))) ?>">Ver proyecto →</a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
