<?php /** @var array $posts */ ?>
<div class="d-flex justify-content-between mb-3">
  <h1 class="h4 mb-0">Blog</h1>
  <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/blog/create')) ?>">Nuevo artículo</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table mb-0"><thead><tr><th>Título</th><th>Estado</th><th></th></tr></thead><tbody>
    <?php foreach ($posts as $p): ?>
    <tr>
      <td><?= e($p['title']) ?></td>
      <td><?= e($p['status']) ?></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/blog/' . (int)$p['id'] . '/edit')) ?>">Editar</a></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
