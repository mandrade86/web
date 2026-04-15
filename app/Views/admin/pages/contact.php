<?php /** @var array $page */ ?>
<h1 class="h4 mb-4">Página Contacto (texto intro)</h1>
<p class="small text-secondary">Teléfono, mapa y WhatsApp se configuran en <a href="<?= e(url('/admin/settings')) ?>">Configuración general</a>.</p>
<form method="post">
  <?= \App\Core\Csrf::field() ?>
  <div class="row g-3">
    <div class="col-12"><label class="form-label">Título</label><input class="form-control" name="title" value="<?= e($page['title'] ?? 'Contacto') ?>"></div>
    <div class="col-12"><label class="form-label">Intro (HTML)</label><textarea class="form-control" name="body" rows="6"><?= e($page['body'] ?? '') ?></textarea></div>
    <div class="col-md-6"><label class="form-label">Meta título</label><input class="form-control" name="meta_title" value="<?= e($page['meta_title'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Meta descripción</label><input class="form-control" name="meta_description" value="<?= e($page['meta_description'] ?? '') ?>"></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Guardar</button></div>
  </div>
</form>
