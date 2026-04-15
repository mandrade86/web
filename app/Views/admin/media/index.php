<?php /** @var array $items */ ?>
<h1 class="h4 mb-4">Biblioteca de medios</h1>
<form method="post" action="<?= e(url('/admin/media/upload')) ?>" enctype="multipart/form-data" class="mb-4"><?= \App\Core\Csrf::field() ?>
  <div class="row g-2 align-items-end">
    <div class="col-md-6"><input type="file" class="form-control" name="file" accept="image/*" required></div>
    <div class="col-md-6"><button class="btn btn-primary" type="submit">Subir</button></div>
  </div>
</form>
<div class="row g-2">
  <?php foreach ($items as $it): ?>
  <div class="col-6 col-md-3 col-lg-2">
    <div class="border rounded p-1 h-100">
      <?php if (str_starts_with((string)($it['mime'] ?? ''), 'image/')): ?>
      <img src="<?= e(upload_url($it['path'])) ?>" class="w-100" alt="" style="height:100px;object-fit:cover">
      <?php endif; ?>
      <div class="small text-truncate" title="<?= e($it['path']) ?>"><?= e(basename((string)$it['path'])) ?></div>
      <form method="post" action="<?= e(url('/admin/media/' . (int)$it['id'] . '/delete')) ?>" onsubmit="return confirm('¿Eliminar?');"><?= \App\Core\Csrf::field() ?>
        <button class="btn btn-sm btn-outline-danger w-100" type="submit">Eliminar</button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>
</div>
