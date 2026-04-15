<?php
/** @var array<string, array> $sections */
/** @var array $featuredProjects */
/** @var array $homeGallery */
$hero = $sections['hero'] ?? [];
$featIntro = $sections['featured_intro'] ?? [];
$commercial = $sections['commercial'] ?? [];
$inst = $sections['institutional'] ?? [];
$cta = $sections['contact_cta'] ?? [];
$heroImg = !empty($hero['image_path']) ? upload_url($hero['image_path']) : '';
$heroStyle = $heroImg !== ''
    ? "background-image:url('" . e($heroImg) . "')"
    : 'background:linear-gradient(135deg,#e8eef6 0%,#f5f3ef 50%,#dfe7f3 100%)';
?>
<section class="lares-hero d-flex align-items-center" style="<?= $heroStyle ?>">
  <div class="container py-5">
    <div class="row">
      <div class="col-lg-7">
        <h1 class="display-5 fw-semibold mb-3" style="color:var(--lares-primary)"><?= e($hero['title'] ?? $branding['tagline'] ?? '') ?></h1>
        <p class="lead text-secondary mb-4"><?= e($hero['subtitle'] ?? '') ?></p>
        <div class="d-flex flex-wrap gap-3">
          <?php if (!empty($hero['cta_primary_label'])): ?>
          <a class="btn btn-primary btn-lg rounded-pill px-4 lares-btn" href="<?= e($hero['cta_primary_url'] ?? url('/proyectos')) ?>"><?= e($hero['cta_primary_label']) ?></a>
          <?php endif; ?>
          <?php if (!empty($hero['cta_secondary_label'])): ?>
          <a class="btn btn-lg rounded-pill px-4 lares-btn-outline" href="<?= e($hero['cta_secondary_url'] ?? url('/nosotros')) ?>"><?= e($hero['cta_secondary_label']) ?></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($featIntro['is_active'])): ?>
<section class="py-5 bg-soft">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <p class="lares-section-title mb-1"><?= e($featIntro['title'] ?? 'Proyectos destacados') ?></p>
        <h2 class="h3 mb-0"><?= e($featIntro['subtitle'] ?? '') ?></h2>
      </div>
      <a class="text-decoration-none fw-semibold" style="color:var(--lares-accent)" href="<?= e(url('/proyectos')) ?>">Ver todos →</a>
    </div>
    <div class="row g-4">
      <?php foreach ($featuredProjects as $p): ?>
      <div class="col-md-6 col-lg-4">
        <article class="card lares-card-project h-100">
          <?php if (!empty($p['cover_image'])): ?>
          <img src="<?= e(upload_url($p['cover_image'])) ?>" class="card-img-top" alt="" loading="lazy" style="height:220px;object-fit:cover">
          <?php endif; ?>
          <div class="card-body">
            <h3 class="h5 card-title"><?= e($p['title']) ?></h3>
            <p class="small text-secondary mb-2"><?= e($p['location'] ?? $p['city'] ?? '') ?></p>
            <?php if (!empty($p['price_from'])): ?>
            <p class="fw-semibold mb-3">Desde <?= e(number_format((float)$p['price_from'], 0, '.', ',')) ?> <?= e($p['currency'] ?? 'USD') ?></p>
            <?php endif; ?>
            <a class="stretched-link text-decoration-none fw-semibold" style="color:var(--lares-accent)" href="<?= e(url('/proyectos/' . rawurlencode($p['slug']))) ?>">Ver proyecto →</a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($commercial['is_active'])): ?>
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <p class="lares-section-title"><?= e($commercial['subtitle'] ?? 'Invertir con nosotros') ?></p>
      <h2 class="h3"><?= e($commercial['title'] ?? '') ?></h2>
      <?php if (!empty($commercial['body'])): ?><p class="text-secondary col-lg-8 mx-auto"><?= nl2br(e($commercial['body'])) ?></p><?php endif; ?>
    </div>
    <?php
    $cards = [];
    if (!empty($commercial['commercial_cards_json'])) {
        $decoded = json_decode((string) $commercial['commercial_cards_json'], true);
        if (is_array($decoded)) {
            $cards = $decoded;
        }
    }
    if ($cards === []) {
        $cards = [
            ['title' => 'Alta plusvalía', 'image' => null],
            ['title' => 'Ubicaciones estratégicas', 'image' => null],
            ['title' => 'Proyectos de lujo', 'image' => null],
        ];
    }
    ?>
    <div class="row g-3">
      <?php foreach ($cards as $card): ?>
      <div class="col-md-4">
        <div class="rounded-4 overflow-hidden shadow-sm h-100">
          <?php if (!empty($card['image'])): ?>
          <img src="<?= e(upload_url($card['image'])) ?>" class="w-100" alt="" loading="lazy" style="height:160px;object-fit:cover">
          <?php else: ?>
          <div class="bg-soft" style="height:160px"></div>
          <?php endif; ?>
          <div class="p-3 text-white text-center" style="background:var(--lares-primary)">
            <span class="fw-semibold"><?= e($card['title'] ?? '') ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a class="btn rounded-pill px-5 text-white" style="background:var(--lares-accent);border:none" href="<?= e($commercial['cta_primary_url'] ?? url('/proyectos')) ?>"><?= e($commercial['cta_primary_label'] ?? 'Conocer proyectos') ?> →</a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($inst['is_active'])): ?>
<section class="py-5 bg-soft">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <p class="lares-section-title"><?= e($inst['subtitle'] ?? 'Diseño que redefine la ciudad') ?></p>
        <h2 class="h3 mb-3"><?= e($inst['title'] ?? 'Creando proyectos icónicos') ?></h2>
        <div class="text-secondary"><?= $inst['body'] ? nl2br(e($inst['body'])) : '' ?></div>
      </div>
      <div class="col-lg-6">
        <?php
        $img = !empty($inst['image_path'])
            ? upload_url($inst['image_path'])
            : 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600"><rect fill="#e8eef6" width="100%" height="100%"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#8a919c" font-family="sans-serif" font-size="24">Imagen institucional</text></svg>');
        ?>
        <img src="<?= e($img) ?>" class="img-fluid rounded-4 shadow" alt="" loading="lazy">
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($homeGallery) && is_array($homeGallery)): ?>
<section class="py-5">
  <div class="container">
    <h2 class="h4 mb-4">Galería</h2>
    <div class="row g-3">
      <?php foreach ($homeGallery as $g): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <img src="<?= e(upload_url($g['image_path'])) ?>" class="w-100 rounded-3 shadow-sm" alt="<?= e($g['caption'] ?? '') ?>" loading="lazy" style="height:180px;object-fit:cover">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($cta['is_active'])): ?>
<section class="py-5" style="background:linear-gradient(120deg, var(--lares-primary), #152d52);color:#fff">
  <div class="container text-center py-4">
    <h2 class="h4 mb-3"><?= e($cta['title'] ?? 'Hablemos de tu próximo proyecto') ?></h2>
    <p class="mb-4 opacity-75"><?= e($cta['subtitle'] ?? '') ?></p>
    <a class="btn btn-light btn-lg rounded-pill px-5" href="<?= e($cta['cta_primary_url'] ?? url('/contacto')) ?>"><?= e($cta['cta_primary_label'] ?? 'Contacto') ?></a>
  </div>
</section>
<?php endif; ?>
