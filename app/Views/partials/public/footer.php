<?php
$b = $branding ?? [];
$s = $settings ?? [];
$logo2 = !empty($b['secondary_logo']) ? upload_url($b['secondary_logo']) : (!empty($b['primary_logo']) ? upload_url($b['primary_logo']) : asset('img/logo-placeholder.svg'));
?>
<footer class="lares-footer text-white pt-5 pb-4 mt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <img src="<?= e($logo2) ?>" alt="" class="mb-3" height="44" style="filter:brightness(0) invert(1)">
        <p class="small opacity-75"><?= e($b['tagline'] ?? '') ?></p>
      </div>
      <div class="col-md-8">
        <div class="row">
          <div class="col-6 col-lg-3">
            <h6 class="text-uppercase small mb-3">Proyectos</h6>
            <ul class="list-unstyled small">
              <li><a class="link-light text-decoration-none opacity-75" href="<?= e(url('/proyectos')) ?>">Listado</a></li>
              <li><a class="link-light text-decoration-none opacity-75" href="<?= e(url('/desarrollos')) ?>">Desarrollos</a></li>
            </ul>
          </div>
          <div class="col-6 col-lg-3">
            <h6 class="text-uppercase small mb-3">Empresa</h6>
            <ul class="list-unstyled small">
              <li><a class="link-light text-decoration-none opacity-75" href="<?= e(url('/nosotros')) ?>">Nosotros</a></li>
              <li><a class="link-light text-decoration-none opacity-75" href="<?= e(url('/equipo')) ?>">Equipo</a></li>
              <li><a class="link-light text-decoration-none opacity-75" href="<?= e(url('/blog')) ?>">Blog</a></li>
              <li><a class="link-light text-decoration-none opacity-75" href="<?= e(url('/contacto')) ?>">Contacto</a></li>
            </ul>
          </div>
          <div class="col-6 col-lg-3">
            <h6 class="text-uppercase small mb-3">Legal</h6>
            <ul class="list-unstyled small">
              <li><a class="link-light text-decoration-none opacity-75" href="<?= e(url('robots.txt')) ?>">robots.txt</a></li>
            </ul>
          </div>
          <div class="col-6 col-lg-3">
            <h6 class="text-uppercase small mb-3">Social</h6>
            <div class="d-flex gap-2">
              <?php if (!empty($s['linkedin_url'])): ?><a class="btn btn-sm btn-outline-light rounded-circle" href="<?= e($s['linkedin_url']) ?>" target="_blank" rel="noopener">in</a><?php endif; ?>
              <?php if (!empty($s['youtube_url'])): ?><a class="btn btn-sm btn-outline-light rounded-circle" href="<?= e($s['youtube_url']) ?>" target="_blank" rel="noopener">▶</a><?php endif; ?>
              <?php if (!empty($s['instagram_url'])): ?><a class="btn btn-sm btn-outline-light rounded-circle" href="<?= e($s['instagram_url']) ?>" target="_blank" rel="noopener">@</a><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <hr class="border-secondary opacity-25 my-4">
    <p class="small text-center opacity-50 mb-0">© <?= date('Y') ?> <?= e($b['site_name'] ?? 'Lares Inmobiliaria') ?>. Honduras.</p>
  </div>
</footer>
