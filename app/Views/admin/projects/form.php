<?php
/** @var ?array $project */
/** @var array $developments */
/** @var string $featuresText */
/** @var array $gallery */
$gallery = $gallery ?? [];
$isEdit = $project !== null;
?>
<h1 class="h4 mb-4"><?= $isEdit ? 'Editar proyecto' : 'Nuevo proyecto' ?></h1>
<form method="post" enctype="multipart/form-data">
  <?= \App\Core\Csrf::field() ?>
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Título</label><input class="form-control" name="title" required value="<?= e($project['title'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($project['slug'] ?? '') ?>" placeholder="auto"></div>
    <div class="col-md-4"><label class="form-label">Tipo</label><input class="form-control" name="type" value="<?= e($project['type'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Ciudad</label><input class="form-control" name="city" value="<?= e($project['city'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Departamento</label><input class="form-control" name="state_region" value="<?= e($project['state_region'] ?? '') ?>"></div>
    <div class="col-12"><label class="form-label">Ubicación / dirección corta</label><input class="form-control" name="location" value="<?= e($project['location'] ?? '') ?>"></div>
    <div class="col-12"><label class="form-label">Resumen</label><textarea class="form-control" name="short_description" rows="2"><?= e($project['short_description'] ?? '') ?></textarea></div>
    <div class="col-12"><label class="form-label">Descripción (HTML)</label><textarea class="form-control font-monospace small" name="description" rows="8"><?= e($project['description'] ?? '') ?></textarea></div>
    <div class="col-md-4"><label class="form-label">Precio desde</label><input class="form-control" type="number" step="0.01" name="price_from" value="<?= e((string)($project['price_from'] ?? '')) ?>"></div>
    <div class="col-md-4"><label class="form-label">Moneda</label><input class="form-control" name="currency" value="<?= e($project['currency'] ?? 'USD') ?>"></div>
    <div class="col-md-4"><label class="form-label">Estado comercial</label><input class="form-control" name="status" value="<?= e($project['status'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Desarrollo relacionado</label>
      <select class="form-select" name="development_id">
        <option value="">— Ninguno —</option>
        <?php foreach ($developments as $d): ?>
        <option value="<?= (int)$d['id'] ?>" <?= (int)($project['development_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['title']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6"><label class="form-label">Portada</label><?php if (!empty($project['cover_image'])): ?><div class="small"><a href="<?= e(upload_url($project['cover_image'])) ?>" target="_blank">Ver</a></div><input type="hidden" name="cover_image_current" value="<?= e($project['cover_image']) ?>"><?php endif; ?><input type="file" class="form-control" name="cover_upload" accept="image/*"></div>
    <div class="col-md-6"><label class="form-label">Brochure PDF</label><?php if (!empty($project['brochure_pdf'])): ?><div class="small"><a href="<?= e(upload_url($project['brochure_pdf'])) ?>" target="_blank">Ver</a></div><input type="hidden" name="brochure_pdf_current" value="<?= e($project['brochure_pdf']) ?>"><?php endif; ?><input type="file" class="form-control" name="brochure_upload" accept="application/pdf"></div>
    <div class="col-md-6"><label class="form-label">Video (URL embed)</label><input class="form-control" name="video_url" value="<?= e($project['video_url'] ?? '') ?>"></div>
    <div class="col-12"><label class="form-label">Mapa (iframe)</label><textarea class="form-control" name="map_embed" rows="3"><?= e($project['map_embed'] ?? '') ?></textarea></div>
    <div class="col-12"><label class="form-label">Amenidades (una por línea)</label><textarea class="form-control" name="features_text" rows="5"><?= e($featuresText) ?></textarea></div>
    <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="featured" id="f1" <?= !empty($project['featured']) ? 'checked' : '' ?>><label class="form-check-label" for="f1">Destacado en inicio</label></div></div>
    <div class="col-12"><label class="form-label">Mensaje WhatsApp específico</label><input class="form-control" name="whatsapp_message" value="<?= e($project['whatsapp_message'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">CTA visita</label><input class="form-control" name="visit_cta_label" value="<?= e($project['visit_cta_label'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Meta título</label><input class="form-control" name="meta_title" value="<?= e($project['meta_title'] ?? '') ?>"></div>
    <div class="col-12"><label class="form-label">Meta descripción</label><textarea class="form-control" name="meta_description" rows="2"><?= e($project['meta_description'] ?? '') ?></textarea></div>
    <?php if ($isEdit): ?>
    <div class="col-12"><label class="form-label">Galería (múltiples)</label><input type="file" class="form-control" name="gallery[]" accept="image/*" multiple></div>
    <div class="col-12">
      <h2 class="h6">Imágenes actuales</h2>
      <div class="table-responsive"><table class="table table-sm"><thead><tr><th></th><th>Leyenda</th><th>Orden</th><th>Activo</th></tr></thead><tbody>
        <?php foreach ($gallery as $g): ?>
        <tr>
          <td><img src="<?= e(upload_url($g['image_path'])) ?>" style="height:40px;width:64px;object-fit:cover"></td>
          <td><input class="form-control form-control-sm" name="gallery_caption[<?= (int)$g['id'] ?>]" value="<?= e($g['caption'] ?? '') ?>"></td>
          <td><input class="form-control form-control-sm" type="number" name="gallery_sort[<?= (int)$g['id'] ?>]" value="<?= (int)$g['sort_order'] ?>"></td>
          <td><input class="form-check-input" type="checkbox" name="gallery_active[<?= (int)$g['id'] ?>]" <?= !empty($g['is_active']) ? 'checked' : '' ?>></td>
        </tr>
        <?php endforeach; ?>
      </tbody></table></div>
    </div>
    <?php endif; ?>
    <div class="col-12">
      <button class="btn btn-primary" type="submit">Guardar</button>
    </div>
  </div>
</form>
<?php if ($isEdit): ?>
<form method="post" action="<?= e(url('/admin/projects/' . (int)$project['id'] . '/delete')) ?>" class="mt-3" onsubmit="return confirm('¿Eliminar proyecto?');"><?= \App\Core\Csrf::field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Eliminar proyecto</button></form>
<?php endif; ?>
