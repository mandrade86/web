<?php /** @var array $categories */ ?>
<h1 class="h4 mb-4">Categorías del blog</h1>
<form method="post" action="<?= e(url('/admin/blog/categories')) ?>" class="row g-2 mb-4"><?= \App\Core\Csrf::field() ?>
  <div class="col-md-4"><input class="form-control" name="name" placeholder="Nombre" required></div>
  <div class="col-md-4"><input class="form-control" name="slug" placeholder="slug (opcional)"></div>
  <div class="col-md-4"><button class="btn btn-primary" type="submit">Añadir categoría</button></div>
</form>
<?php foreach ($categories as $c): ?>
<form method="post" action="<?= e(url('/admin/blog/categories/' . (int)$c['id'])) ?>" class="row g-2 align-items-center mb-2 p-2 bg-white rounded border"><?= \App\Core\Csrf::field() ?>
  <div class="col-md-4"><input class="form-control form-control-sm" name="name" value="<?= e($c['name']) ?>" required></div>
  <div class="col-md-4"><input class="form-control form-control-sm" name="slug" value="<?= e($c['slug']) ?>"></div>
  <div class="col-md-4">
    <button class="btn btn-sm btn-outline-primary" type="submit">Guardar</button>
    <button class="btn btn-sm btn-outline-danger" type="submit" formaction="<?= e(url('/admin/blog/categories/' . (int)$c['id'] . '/delete')) ?>" onclick="return confirm('¿Eliminar?');">Eliminar</button>
  </div>
</form>
<?php endforeach; ?>
