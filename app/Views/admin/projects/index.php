<?php /** @var array $projects */ ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Proyectos</h1>
  <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/projects/create')) ?>">Nuevo proyecto</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table table-hover mb-0">
    <thead><tr><th>Título</th><th>Ciudad</th><th>Estado</th><th>Destacado</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($projects as $p): ?>
      <tr>
        <td><?= e($p['title']) ?></td>
        <td><?= e($p['city'] ?? '') ?></td>
        <td><?= e($p['status'] ?? '') ?></td>
        <td><?= !empty($p['featured']) ? 'Sí' : '' ?></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/projects/' . (int)$p['id'] . '/edit')) ?>">Editar</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
