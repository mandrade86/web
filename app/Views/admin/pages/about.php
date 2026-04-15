<?php /** @var array $page */ ?>
<h1 class="h4 mb-4">Página Nosotros</h1>
<form method="post" enctype="multipart/form-data">
  <?= \App\Core\Csrf::field() ?>
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Título</label><input class="form-control" name="title" value="<?= e($page['title'] ?? 'Nosotros') ?>"></div>
    <div class="col-12"><label class="form-label">Imagen hero</label><?php if (!empty($page['hero_image'])): ?><div class="small"><a href="<?= e(upload_url($page['hero_image'])) ?>" target="_blank">Ver</a></div><input type="hidden" name="hero_current" value="<?= e($page['hero_image']) ?>"><?php endif; ?><input type="file" class="form-control" name="hero_upload" accept="image/*"></div>
    <div class="col-12"><label class="form-label">Historia</label><textarea class="form-control" name="history" rows="4"><?= e($page['history'] ?? '') ?></textarea></div>
    <div class="col-md-6"><label class="form-label">Misión</label><textarea class="form-control" name="mission" rows="4"><?= e($page['mission'] ?? '') ?></textarea></div>
    <div class="col-md-6"><label class="form-label">Visión</label><textarea class="form-control" name="vision" rows="4"><?= e($page['vision'] ?? '') ?></textarea></div>
    <div class="col-12"><label class="form-label">Valores</label><textarea class="form-control" name="values_text" rows="3"><?= e($page['values_text'] ?? '') ?></textarea></div>
    <div class="col-12"><label class="form-label">Cuerpo adicional (HTML)</label><textarea class="form-control" name="body" rows="6"><?= e($page['body'] ?? '') ?></textarea></div>
    <div class="col-md-6"><label class="form-label">Meta título</label><input class="form-control" name="meta_title" value="<?= e($page['meta_title'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Meta descripción</label><input class="form-control" name="meta_description" value="<?= e($page['meta_description'] ?? '') ?>"></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Guardar</button></div>
  </div>
</form>
