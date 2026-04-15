<?php
/** @var string $content */
use App\Core\Session;

$c = app_config();
Session::start($c['session_name']);
$flashOk = $_SESSION['flash_success'] ?? null;
$flashErr = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
$user = \App\Core\Auth::user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin — <?= e($branding['site_name'] ?? 'CMS') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="d-flex">
  <aside class="admin-sidebar border-end p-3">
    <a class="text-decoration-none fw-bold d-block mb-4" href="<?= e(url('/admin')) ?>">Panel Lares</a>
    <nav class="nav flex-column gap-1 small">
      <a class="nav-link" href="<?= e(url('/admin')) ?>">Dashboard</a>
      <a class="nav-link" href="<?= e(url('/admin/settings')) ?>">Configuración</a>
      <a class="nav-link" href="<?= e(url('/admin/branding')) ?>">Branding</a>
      <a class="nav-link" href="<?= e(url('/admin/home')) ?>">Inicio</a>
      <a class="nav-link" href="<?= e(url('/admin/projects')) ?>">Proyectos</a>
      <a class="nav-link" href="<?= e(url('/admin/developments')) ?>">Desarrollos</a>
      <a class="nav-link" href="<?= e(url('/admin/blog')) ?>">Blog</a>
      <a class="nav-link" href="<?= e(url('/admin/blog/categories')) ?>">Categorías blog</a>
      <a class="nav-link" href="<?= e(url('/admin/blog/tags')) ?>">Etiquetas</a>
      <a class="nav-link" href="<?= e(url('/admin/team')) ?>">Equipo</a>
      <a class="nav-link" href="<?= e(url('/admin/pages/about')) ?>">Página Nosotros</a>
      <a class="nav-link" href="<?= e(url('/admin/pages/contact')) ?>">Página Contacto</a>
      <a class="nav-link" href="<?= e(url('/admin/messages')) ?>">Mensajes</a>
      <a class="nav-link" href="<?= e(url('/admin/media')) ?>">Medios</a>
      <a class="nav-link" href="<?= e(url('/admin/users')) ?>">Usuarios</a>
      <hr>
      <a class="nav-link" href="<?= e(url('/')) ?>" target="_blank">Ver sitio</a>
      <a class="nav-link text-danger" href="<?= e(url('/admin/logout')) ?>">Salir</a>
    </nav>
    <?php if ($user): ?>
      <p class="small text-muted mt-4 mb-0"><?= e($user['email']) ?></p>
    <?php endif; ?>
  </aside>
  <main class="admin-main flex-grow-1 p-4">
    <?php if ($flashOk): ?><div class="alert alert-success"><?= e($flashOk) ?></div><?php endif; ?>
    <?php if ($flashErr): ?><div class="alert alert-danger"><?= e($flashErr) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
