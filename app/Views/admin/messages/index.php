<?php /** @var array $messages */ ?>
<h1 class="h4 mb-4">Mensajes de contacto</h1>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table table-sm mb-0"><thead><tr><th>Fecha</th><th>Nombre</th><th>Correo</th><th>Origen</th><th>Proyecto</th><th></th></tr></thead><tbody>
    <?php foreach ($messages as $m): ?>
    <tr>
      <td class="text-nowrap small"><?= e($m['created_at'] ?? '') ?></td>
      <td><?= e($m['name']) ?></td>
      <td><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></td>
      <td><?= e($m['source'] ?? '') ?></td>
      <td><?= e($m['project_title'] ?? '') ?></td>
      <td class="text-end">
        <form method="post" action="<?= e(url('/admin/messages/' . (int)$m['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('¿Eliminar?');"><?= \App\Core\Csrf::field() ?>
          <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
        </form>
      </td>
    </tr>
    <tr><td colspan="6" class="bg-light small"><?= nl2br(e($m['message'])) ?></td></tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
