<?php
/** @var ?array $post */
/** @var array $categories */
/** @var array $tags */
/** @var array $selectedTags */
$selectedTags = $selectedTags ?? [];
$e = $post !== null;
?>
<h1 class="h4 mb-4"><?= $e ? 'Editar artículo' : 'Nuevo artículo' ?></h1>
<form method="post" enctype="multipart/form-data">
  <?= \App\Core\Csrf::field() ?>
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Título</label><input class="form-control" name="title" required value="<?= e($post['title'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($post['slug'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Categoría</label>
      <select class="form-select" name="category_id">
        <option value="">—</option>
        <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= ($e && (int)($post['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6"><label class="form-label">Estado</label>
      <select class="form-select" name="status">
        <option value="draft" <?= !$e || ($post['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Borrador</option>
        <option value="published" <?= $e && ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Publicado</option>
      </select>
    </div>
    <div class="col-12"><label class="form-label">Extracto</label><textarea class="form-control" name="excerpt" rows="2"><?= e($post['excerpt'] ?? '') ?></textarea></div>
    <div class="col-12"><label class="form-label">Cuerpo (HTML)</label><textarea class="form-control font-monospace small" name="body" rows="14" required><?= e($post['body'] ?? '') ?></textarea></div>
    <div class="col-md-6"><label class="form-label">Imagen destacada (URL o subir)</label><?php if ($e && !empty($post['featured_image'])): ?><div class="small"><a href="<?= e(upload_url($post['featured_image'])) ?>" target="_blank">Actual</a></div><input type="hidden" name="featured_image" value="<?= e($post['featured_image']) ?>"><?php endif; ?><input type="file" class="form-control" name="featured_upload" accept="image/*"></div>
    <div class="col-md-6"><label class="form-label">Publicado el</label><input class="form-control" type="datetime-local" name="published_at" value="<?= e(isset($post['published_at']) && $post['published_at'] ? str_replace(' ', 'T', substr((string)$post['published_at'], 0, 16)) : '') ?>"></div>
    <div class="col-12"><label class="form-label">Etiquetas</label><div class="d-flex flex-wrap gap-2"><?php foreach ($tags as $t): ?><div class="form-check"><input class="form-check-input" type="checkbox" name="tag_ids[]" value="<?= (int)$t['id'] ?>" id="tg<?= (int)$t['id'] ?>" <?= in_array((int)$t['id'], $selectedTags, true) ? 'checked' : '' ?>><label class="form-check-label" for="tg<?= (int)$t['id'] ?>"><?= e($t['name']) ?></label></div><?php endforeach; ?></div></div>
    <div class="col-md-6"><label class="form-label">Meta título</label><input class="form-control" name="meta_title" value="<?= e($post['meta_title'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Meta descripción</label><input class="form-control" name="meta_description" value="<?= e($post['meta_description'] ?? '') ?>"></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Guardar</button></div>
  </div>
</form>
<?php if ($e): ?>
<form method="post" class="mt-3" action="<?= e(url('/admin/blog/' . (int)$post['id'] . '/delete')) ?>" onsubmit="return confirm('¿Eliminar?');"><?= \App\Core\Csrf::field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button></form>
<?php endif; ?>
