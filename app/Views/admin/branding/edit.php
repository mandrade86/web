<?php /** @var array $branding */ $fontOpts = ['Montserrat','Poppins','Inter','Playfair Display','DM Sans','Lato','Source Sans 3']; ?>
<h1 class="h4 mb-2">Branding e identidad visual</h1>
<p class="text-secondary small mb-4">Los cambios se aplican al instante en el sitio público mediante variables CSS.</p>
<form method="post" enctype="multipart/form-data" class="row g-3">
  <?= \App\Core\Csrf::field() ?>
  <div class="col-md-6"><label class="form-label">Nombre del sitio</label><input class="form-control" name="site_name" value="<?= e($branding['site_name'] ?? '') ?>" required></div>
  <div class="col-md-6"><label class="form-label">Eslogan / tagline</label><input class="form-control" name="tagline" value="<?= e($branding['tagline'] ?? '') ?>"></div>
  <div class="col-md-4"><label class="form-label">Logo principal</label><?php if (!empty($branding['primary_logo'])): ?><div class="small mb-1"><a href="<?= e(upload_url($branding['primary_logo'])) ?>" target="_blank">Ver actual</a></div><?php endif; ?><input class="form-control" type="file" name="primary_logo" accept="image/*"></div>
  <div class="col-md-4"><label class="form-label">Logo secundario (footer / claro)</label><?php if (!empty($branding['secondary_logo'])): ?><div class="small mb-1"><a href="<?= e(upload_url($branding['secondary_logo'])) ?>" target="_blank">Ver actual</a></div><?php endif; ?><input class="form-control" type="file" name="secondary_logo" accept="image/*"></div>
  <div class="col-md-4"><label class="form-label">Favicon</label><?php if (!empty($branding['favicon'])): ?><div class="small mb-1"><a href="<?= e(upload_url($branding['favicon'])) ?>" target="_blank">Ver actual</a></div><?php endif; ?><input class="form-control" type="file" name="favicon" accept="image/*"></div>
  <div class="col-md-6"><label class="form-label">Tipografía principal (Google Fonts)</label>
    <select class="form-select" name="primary_font">
      <?php foreach ($fontOpts as $o): ?>
      <option value="<?= e($o) ?>" <?= ($branding['primary_font'] ?? '') === $o ? 'selected' : '' ?>><?= e($o) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6"><label class="form-label">Tipografía secundaria</label>
    <select class="form-select" name="secondary_font">
      <?php foreach ($fontOpts as $o): ?>
      <option value="<?= e($o) ?>" <?= ($branding['secondary_font'] ?? '') === $o ? 'selected' : '' ?>><?= e($o) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12"><label class="form-label">URL CSS de fuente personalizada (opcional, reemplaza Google Fonts si se completa)</label><input class="form-control" name="custom_font_css_url" value="<?= e($branding['custom_font_css_url'] ?? '') ?>" placeholder="https://…"></div>
  <div class="col-md-4"><label class="form-label">Color primario</label><input class="form-control form-control-color w-100" type="color" name="primary_color" value="<?= e($branding['primary_color'] ?? '#0f2744') ?>"></div>
  <div class="col-md-4"><label class="form-label">Color secundario (fondos)</label><input class="form-control form-control-color w-100" type="color" name="secondary_color" value="<?= e($branding['secondary_color'] ?? '#f5f3ef') ?>"></div>
  <div class="col-md-4"><label class="form-label">Acento (dorado)</label><input class="form-control form-control-color w-100" type="color" name="accent_color" value="<?= e($branding['accent_color'] ?? '#c9a962') ?>"></div>
  <div class="col-md-4"><label class="form-label">Botones</label><input class="form-control form-control-color w-100" type="color" name="button_color" value="<?= e($branding['button_color'] ?? '#0f2744') ?>"></div>
  <div class="col-md-4"><label class="form-label">Enlaces</label><input class="form-control form-control-color w-100" type="color" name="link_color" value="<?= e($branding['link_color'] ?? '#0f2744') ?>"></div>
  <div class="col-md-4"><label class="form-label">Footer</label><input class="form-control form-control-color w-100" type="color" name="footer_color" value="<?= e($branding['footer_color'] ?? '#0a1a2e') ?>"></div>
  <div class="col-12"><button class="btn btn-primary" type="submit">Guardar branding</button></div>
</form>
