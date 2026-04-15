<?php /** @var array $tags */ ?>
<h1 class="h4 mb-4">Etiquetas</h1>
<form method="post" action="<?= e(url('/admin/blog/tags')) ?>" class="row g-2 mb-4"><?= \App\Core\Csrf::field() ?>
  <div class="col-md-4"><input class="form-control" name="name" placeholder="Nombre" required></div>
  <div class="col-md-4"><input class="form-control" name="slug" placeholder="slug"></div>
  <div class="col-md-4"><button class="btn btn-primary" type="submit">Añadir</button></div>
</form>
<ul class="list-group">
  <?php foreach ($tags as $t): ?>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    <span><?= e($t['name']) ?> <small class="text-muted">(<?= e($t['slug']) ?>)</small></span>
    <form method="post" action="<?= e(url('/admin/blog/tags/' . (int)$t['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('¿Eliminar?');"><?= \App\Core\Csrf::field() ?>
      <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
    </form>
  </li>
  <?php endforeach; ?>
</ul>
