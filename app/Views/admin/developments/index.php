<?php /** @var array $items */ ?>
<div class="d-flex justify-content-between mb-3">
  <h1 class="h4 mb-0">Desarrollos</h1>
  <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/developments/create')) ?>">Nuevo</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table mb-0"><thead><tr><th>Título</th><th>Ciudad</th><th>Orden</th><th></th></tr></thead><tbody>
    <?php foreach ($items as $d): ?>
    <tr>
      <td><?= e($d['title']) ?></td>
      <td><?= e($d['city'] ?? '') ?></td>
      <td><?= (int)($d['sort_order'] ?? 0) ?></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/developments/' . (int)$d['id'] . '/edit')) ?>">Editar</a></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
