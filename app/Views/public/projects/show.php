<?php
/** @var array $project */
/** @var array $gallery */
/** @var array $features */
/** @var array $related */
$s = $settings ?? [];
$wa = ($s['whatsapp_on_projects'] ?? 1) && !empty($s['whatsapp_number']);
$msg = $project['whatsapp_message'] ?? $s['whatsapp_default_message'] ?? '';
$waLink = $wa ? whatsapp_link($s['whatsapp_number'], $msg) : '#';
?>
<section class="position-relative">
  <?php if (!empty($project['cover_image'])): ?>
  <div class="ratio ratio-21x9" style="max-height:420px;overflow:hidden">
    <img src="<?= e(upload_url($project['cover_image'])) ?>" class="object-fit-cover w-100" alt="" loading="lazy">
  </div>
  <?php endif; ?>
  <div class="container py-5">
    <div class="row g-5">
      <div class="col-lg-7">
        <p class="lares-section-title mb-1"><?= e($project['type'] ?? 'Proyecto') ?></p>
        <h1 class="h2 mb-2"><?= e($project['title']) ?></h1>
        <p class="text-secondary mb-4"><?= e($project['location'] ?? '') ?> · <?= e($project['city'] ?? '') ?> <?= !empty($project['state_region']) ? '· ' . e($project['state_region']) : '' ?></p>
        <div class="lead mb-4"><?= $project['description'] ?? '' ?></div>
        <?php if ($features): ?>
        <h2 class="h5 mb-3">Amenidades</h2>
        <ul class="row row-cols-1 row-cols-md-2">
          <?php foreach ($features as $f): ?>
          <li class="mb-2"><span class="text-accent me-2">✓</span><?= e($f['label']) ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <?php if (!empty($project['video_url'])): ?>
        <div class="ratio ratio-16x9 my-4">
          <iframe src="<?= e($project['video_url']) ?>" title="Video" allowfullscreen></iframe>
        </div>
        <?php endif; ?>
        <?php if (!empty($project['map_embed'])): ?>
        <div class="my-4"><?= $project['map_embed'] ?></div>
        <?php endif; ?>
      </div>
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top:1rem">
          <?php if (!empty($project['price_from'])): ?>
          <p class="small text-secondary mb-1">Desde</p>
          <p class="h4 mb-3"><?= e(number_format((float)$project['price_from'], 0, '.', ',')) ?> <?= e($project['currency'] ?? 'USD') ?></p>
          <?php endif; ?>
          <p class="small mb-1">Estado: <strong><?= e($project['status'] ?? '') ?></strong></p>
          <?php if (!empty($project['brochure_pdf'])): ?>
          <a class="btn btn-outline-secondary w-100 mb-2" href="<?= e(upload_url($project['brochure_pdf'])) ?>" target="_blank" rel="noopener">Descargar brochure (PDF)</a>
          <?php endif; ?>
          <?php if ($wa): ?>
          <a class="btn w-100 mb-2 text-white" style="background:#25d366" href="<?= e($waLink) ?>" target="_blank" rel="noopener">WhatsApp</a>
          <?php endif; ?>
          <a class="btn btn-primary w-100 lares-btn mb-3" href="#form-proyecto"><?= e($project['visit_cta_label'] ?? 'Agendar visita') ?></a>
          <hr>
          <h2 class="h6" id="form-proyecto">Solicitar información</h2>
          <?php if (isset($_GET['ok'])): ?><div class="alert alert-success small">Mensaje enviado.</div><?php endif; ?>
          <?php if (isset($_GET['err'])): ?><div class="alert alert-danger small">Revise los datos e intente de nuevo.</div><?php endif; ?>
          <form method="post" action="<?= e(url('/proyectos/' . rawurlencode($project['slug']) . '/contacto')) ?>" class="small">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
            <div class="mb-2">
              <label class="form-label">Nombre</label>
              <input class="form-control" name="name" required value="<?= e(old('name')) ?>">
            </div>
            <div class="mb-2">
              <label class="form-label">Correo</label>
              <input type="email" class="form-control" name="email" required value="<?= e(old('email')) ?>">
            </div>
            <div class="mb-2">
              <label class="form-label">Teléfono</label>
              <input class="form-control" name="phone" value="<?= e(old('phone')) ?>">
            </div>
            <div class="mb-2">
              <label class="form-label">Mensaje</label>
              <textarea class="form-control" name="message" rows="3" required><?= e(old('message')) ?></textarea>
            </div>
            <button class="btn btn-primary w-100 lares-btn" type="submit">Enviar</button>
          </form>
        </div>
      </div>
    </div>
    <?php if ($gallery): ?>
    <h2 class="h5 mt-5 mb-3">Galería</h2>
    <div class="row g-2">
      <?php foreach ($gallery as $g): ?>
      <div class="col-6 col-md-4">
        <a href="<?= e(upload_url($g['image_path'])) ?>" target="_blank" rel="noopener">
          <img src="<?= e(upload_url($g['image_path'])) ?>" class="w-100 rounded-3" alt="<?= e($g['caption'] ?? '') ?>" loading="lazy" style="height:200px;object-fit:cover">
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($related): ?>
    <h2 class="h5 mt-5 mb-3">Proyectos relacionados</h2>
    <div class="row g-3">
      <?php foreach ($related as $rp): ?>
      <div class="col-md-4">
        <a class="text-decoration-none text-dark" href="<?= e(url('/proyectos/' . rawurlencode($rp['slug']))) ?>">
          <div class="card h-100 border-0 shadow-sm">
            <?php if (!empty($rp['cover_image'])): ?>
            <img src="<?= e(upload_url($rp['cover_image'])) ?>" class="card-img-top" alt="" loading="lazy" style="height:140px;object-fit:cover">
            <?php endif; ?>
            <div class="card-body">
              <div class="fw-semibold"><?= e($rp['title']) ?></div>
              <div class="small text-secondary"><?= e($rp['city'] ?? '') ?></div>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
