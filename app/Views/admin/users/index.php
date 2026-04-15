<?php /** @var array $users */ ?>
<div class="d-flex justify-content-between mb-3">
  <h1 class="h4 mb-0">Usuarios</h1>
  <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/users/create')) ?>">Nuevo</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table mb-0"><thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th></th></tr></thead><tbody>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= e($u['name']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['role']) ?></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/users/' . (int)$u['id'] . '/edit')) ?>">Editar</a></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
