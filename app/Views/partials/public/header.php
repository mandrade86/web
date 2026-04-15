<?php
$b = $branding ?? [];
$s = $settings ?? [];
$logo = !empty($b['primary_logo']) ? upload_url($b['primary_logo']) : asset('img/logo-placeholder.svg');
?>
<header class="lares-header border-bottom">
  <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('/')) ?>">
        <img src="<?= e($logo) ?>" alt="<?= e($b['site_name'] ?? 'Logo') ?>" class="lares-logo" height="40">
        <span class="fw-semibold text-uppercase tracking-tight" style="letter-spacing:.08em;color:var(--lares-primary)"><?= e($b['site_name'] ?? 'Lares') ?></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Comprar</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= e(url('/proyectos')) ?>">Proyectos</a></li>
              <li><a class="dropdown-item" href="<?= e(url('/desarrollos')) ?>">Desarrollos</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('/proyectos')) ?>">Proyectos</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Inversionistas</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= e(url('/blog')) ?>">Blog</a></li>
              <li><a class="dropdown-item" href="<?= e(url('/nosotros')) ?>">Nosotros</a></li>
            </ul>
          </li>
        </ul>
        <a class="btn btn-primary rounded-pill px-4 lares-btn" href="<?= e(url('/contacto')) ?>">Contacto</a>
      </div>
    </div>
  </nav>
</header>
