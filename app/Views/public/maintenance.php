<?php
$b = $branding ?? [];
$primary = e($b['primary_color'] ?? '#0f2744');
$accent = e($b['accent_color'] ?? '#c9a962');
$site = e($b['site_name'] ?? 'Sitio web');
$htmlMsg = $message ?? ($settings['maintenance_message'] ?? null);
$loginUrl = e(url('/admin/login'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Sitio en construcción — <?= $site ?></title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      background: linear-gradient(145deg, #f5f3ef 0%, #e8eef6 50%, #f0ebe3 100%);
      color: #1a1a1a;
      padding: 1.5rem;
    }
    .box {
      max-width: 32rem;
      text-align: center;
      padding: 2.5rem 2rem;
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 20px 60px rgba(15, 39, 68, 0.08);
      border: 1px solid rgba(15, 39, 68, 0.06);
    }
    h1 {
      font-size: 1.35rem;
      font-weight: 600;
      color: <?= $primary ?>;
      margin: 0 0 0.75rem;
      letter-spacing: 0.02em;
    }
    .line {
      width: 48px;
      height: 3px;
      background: <?= $accent ?>;
      margin: 0 auto 1.25rem;
      border-radius: 2px;
    }
    p { margin: 0 0 1rem; color: #5c6570; line-height: 1.6; font-size: 0.95rem; }
    .msg { margin-top: 0.5rem; }
    a {
      display: inline-block;
      margin-top: 1.25rem;
      font-size: 0.85rem;
      color: <?= $primary ?>;
      text-decoration: none;
      opacity: 0.85;
    }
    a:hover { text-decoration: underline; opacity: 1; }
  </style>
</head>
<body>
  <div class="box">
    <div class="line" aria-hidden="true"></div>
    <h1>Sitio en construcción</h1>
    <p>Estamos preparando una nueva experiencia. Pronto estaremos en línea.</p>
    <?php if ($htmlMsg): ?>
    <div class="msg"><?= $htmlMsg ?></div>
    <?php endif; ?>
    <a href="<?= $loginUrl ?>">Acceso administración</a>
  </div>
</body>
</html>
