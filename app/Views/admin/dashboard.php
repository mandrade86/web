<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Dashboard</h1>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-secondary">Proyectos</div><div class="h3 mb-0"><?= (int)($stats['projects'] ?? 0) ?></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-secondary">Artículos</div><div class="h3 mb-0"><?= (int)($stats['posts'] ?? 0) ?></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-secondary">Mensajes</div><div class="h3 mb-0"><?= (int)($stats['messages'] ?? 0) ?></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-secondary">Medios</div><div class="h3 mb-0"><?= (int)($stats['media'] ?? 0) ?></div></div></div>
</div>
<p class="text-secondary small">Use el menú lateral para administrar contenido, branding y SEO.</p>
