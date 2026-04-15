<?php
/** @var array $sections */
/** @var array $gallery */
function sec(array $sections, string $key): array {
    return $sections[$key] ?? ['title'=>'','subtitle'=>'','body'=>'','image_path'=>'','cta_primary_label'=>'','cta_primary_url'=>'','cta_secondary_label'=>'','cta_secondary_url'=>'','commercial_cards_json'=>'','sort_order'=>0,'is_active'=>1];
}
?>
<h1 class="h4 mb-4">Página de inicio</h1>
<form method="post" enctype="multipart/form-data">
  <?= \App\Core\Csrf::field() ?>
  <?php
  $blocks = [
    'hero' => 'Hero principal',
    'featured_intro' => 'Intro proyectos destacados',
    'commercial' => 'Invertir con nosotros',
    'institutional' => 'Bloque institucional',
    'contact_cta' => 'CTA contacto final',
  ];
  foreach ($blocks as $key => $label):
    $s = sec($sections, $key);
    $pfx = 'section_' . $key . '_';
  ?>
  <div class="card mb-4">
    <div class="card-header fw-semibold"><?= e($label) ?></div>
    <div class="card-body row g-2">
      <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="<?= e($pfx) ?>is_active" id="a<?= e($key) ?>" <?= !empty($s['is_active']) ? 'checked' : '' ?>><label class="form-check-label" for="a<?= e($key) ?>">Activo</label></div></div>
      <div class="col-md-6"><label class="form-label">Título</label><input class="form-control" name="<?= e($pfx) ?>title" value="<?= e($s['title'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Subtítulo</label><input class="form-control" name="<?= e($pfx) ?>subtitle" value="<?= e($s['subtitle'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Texto / cuerpo</label><textarea class="form-control" name="<?= e($pfx) ?>body" rows="3"><?= e($s['body'] ?? '') ?></textarea></div>
      <?php if (in_array($key, ['hero','institutional'], true)): ?>
      <div class="col-12"><label class="form-label">Imagen (<?= e($key) ?>)</label><?php if (!empty($s['image_path'])): ?><div class="small"><a href="<?= e(upload_url($s['image_path'])) ?>" target="_blank">Actual</a></div><?php endif; ?><input type="file" class="form-control" name="<?= e($key) ?>_image" accept="image/*"></div>
      <input type="hidden" name="<?= e($pfx) ?>image_path" value="<?= e($s['image_path'] ?? '') ?>">
      <?php endif; ?>
      <div class="col-md-3"><label class="form-label">CTA primario texto</label><input class="form-control" name="<?= e($pfx) ?>cta_primary_label" value="<?= e($s['cta_primary_label'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">CTA primario URL</label><input class="form-control" name="<?= e($pfx) ?>cta_primary_url" value="<?= e($s['cta_primary_url'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">CTA secundario texto</label><input class="form-control" name="<?= e($pfx) ?>cta_secondary_label" value="<?= e($s['cta_secondary_label'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">CTA secundario URL</label><input class="form-control" name="<?= e($pfx) ?>cta_secondary_url" value="<?= e($s['cta_secondary_url'] ?? '') ?>"></div>
      <?php if ($key === 'commercial'): ?>
      <div class="col-12"><label class="form-label">Tarjetas comerciales (JSON array: title, image opcional)</label><textarea class="form-control font-monospace small" name="<?= e($pfx) ?>commercial_cards_json" rows="5"><?= e($s['commercial_cards_json'] ?? '') ?></textarea></div>
      <?php endif; ?>
      <div class="col-md-2"><label class="form-label">Orden</label><input class="form-control" type="number" name="<?= e($pfx) ?>sort_order" value="<?= (int)($s['sort_order'] ?? 0) ?>"></div>
    </div>
  </div>
  <?php endforeach; ?>

  <div class="card mb-4">
    <div class="card-header fw-semibold">Galería inicio</div>
    <div class="card-body">
      <label class="form-label">Subir imágenes (múltiples)</label>
      <input type="file" class="form-control" name="gallery_new[]" accept="image/*" multiple>
      <div class="table-responsive mt-3">
        <table class="table table-sm align-middle">
          <thead><tr><th>Imagen</th><th>Leyenda</th><th>Orden</th><th>Activo</th><th>Destacada</th></tr></thead>
          <tbody>
            <?php foreach ($gallery as $g): ?>
            <tr>
              <td><img src="<?= e(upload_url($g['image_path'])) ?>" alt="" style="height:48px;width:72px;object-fit:cover"></td>
              <td><input class="form-control form-control-sm" name="gallery_caption[<?= (int)$g['id'] ?>]" value="<?= e($g['caption'] ?? '') ?>"></td>
              <td><input class="form-control form-control-sm" type="number" name="gallery_sort[<?= (int)$g['id'] ?>]" value="<?= (int)$g['sort_order'] ?>"></td>
              <td><input class="form-check-input" type="checkbox" name="gallery_active[<?= (int)$g['id'] ?>]" <?= !empty($g['is_active']) ? 'checked' : '' ?>></td>
              <td><input class="form-check-input" type="checkbox" name="gallery_featured[<?= (int)$g['id'] ?>]" <?= !empty($g['is_featured']) ? 'checked' : '' ?>></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <button class="btn btn-primary" type="submit">Guardar inicio</button>
</form>
