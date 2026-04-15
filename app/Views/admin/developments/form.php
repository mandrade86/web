<?php /** @var ?array $item */ $e = $item !== null; ?>
<h1 class="h4 mb-4"><?= $e ? 'Editar desarrollo' : 'Nuevo desarrollo' ?></h1>
<form method="post" enctype="multipart/form-data">
  <?= \App\Core\Csrf::field() ?>
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Título</label><input class="form-control" name="title" required value="<?= e($item['title'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($item['slug'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Ciudad</label><input class="form-control" name="city" value="<?= e($item['city'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Ubicación</label><input class="form-control" name="location" value="<?= e($item['location'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Tipo</label><input class="form-control" name="type" value="<?= e($item['type'] ?? '') ?>"></div>
    <div class="col-12"><label class="form-label">Resumen</label><textarea class="form-control" name="short_description" rows="2"><?= e($item['short_description'] ?? '') ?></textarea></div>
    <div class="col-12"><label class="form-label">Descripción (HTML)</label><textarea class="form-control" name="description" rows="6"><?= e($item['description'] ?? '') ?></textarea></div>
    <div class="col-md-4"><label class="form-label">Estado</label><input class="form-control" name="status" value="<?= e($item['status'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Orden</label><input class="form-control" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>"></div>
    <div class="col-md-4"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="is_published" id="ip" <?= !$e || !empty($item['is_published']) ? 'checked' : '' ?>><label class="form-check-label" for="ip">Publicado</label></div></div>
    <div class="col-12"><label class="form-label">Portada</label><?php if ($e && !empty($item['cover_image'])): ?><div class="small"><a href="<?= e(upload_url($item['cover_image'])) ?>" target="_blank">Ver</a></div><input type="hidden" name="cover_image_current" value="<?= e($item['cover_image']) ?>"><?php endif; ?><input type="file" class="form-control" name="cover_upload" accept="image/*"></div>
    <div class="col-md-6"><label class="form-label">Meta título</label><input class="form-control" name="meta_title" value="<?= e($item['meta_title'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Meta descripción</label><input class="form-control" name="meta_description" value="<?= e($item['meta_description'] ?? '') ?>"></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Guardar</button></div>
  </div>
</form>
<?php if ($e): ?>
<form method="post" class="mt-3" action="<?= e(url('/admin/developments/' . (int)$item['id'] . '/delete')) ?>" onsubmit="return confirm('¿Eliminar?');"><?= \App\Core\Csrf::field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button></form>
<?php endif; ?>
