<?php /** @var array $members */ ?>
<div class="d-flex justify-content-between mb-3">
  <h1 class="h4 mb-0">Equipo</h1>
  <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/team/create')) ?>">Nuevo miembro</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table mb-0"><thead><tr><th>Nombre</th><th>Cargo</th><th>Orden</th><th></th></tr></thead><tbody>
    <?php foreach ($members as $m): ?>
    <tr>
      <td><?= e($m['name']) ?></td>
      <td><?= e($m['role_title'] ?? '') ?></td>
      <td><?= (int)$m['sort_order'] ?></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/team/' . (int)$m['id'] . '/edit')) ?>">Editar</a></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
