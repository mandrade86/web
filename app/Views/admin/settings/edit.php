<?php /** @var array $settings */ ?>
<h1 class="h4 mb-4">Configuración general</h1>

<form method="post" class="row g-3">
  <?= \App\Core\Csrf::field() ?>

  <div class="col-12">
    <div class="card border-warning">
      <div class="card-body">
        <h2 class="h6 card-title">Sitio en construcción</h2>
        <p class="small text-secondary mb-3">Si está activo, los visitantes ven un aviso (HTTP 503). Quien tenga sesión iniciada en el panel sigue viendo el sitio completo.</p>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maint" <?= !empty($settings['maintenance_mode']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="maint">Activar modo construcción (público bloqueado)</label>
        </div>
        <label class="form-label">Mensaje opcional (texto o HTML breve)</label>
        <textarea class="form-control" name="maintenance_message" rows="3" placeholder="Ej.: Estamos preparando algo especial. Volvemos pronto."><?= e($settings['maintenance_message'] ?? '') ?></textarea>
      </div>
    </div>
  </div>

  <div class="col-md-6"><label class="form-label">Correo de contacto</label><input class="form-control" name="contact_email" value="<?= e($settings['contact_email'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Teléfono</label><input class="form-control" name="contact_phone" value="<?= e($settings['contact_phone'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">WhatsApp (solo números, ej. 50499999999)</label><input class="form-control" name="whatsapp_number" value="<?= e($settings['whatsapp_number'] ?? '') ?>"></div>
  <div class="col-12"><label class="form-label">Mensaje predeterminado WhatsApp</label><textarea class="form-control" name="whatsapp_default_message" rows="2"><?= e($settings['whatsapp_default_message'] ?? '') ?></textarea></div>
  <div class="col-12">
    <div class="form-check"><input class="form-check-input" type="checkbox" name="whatsapp_float_enabled" id="w1" <?= !empty($settings['whatsapp_float_enabled']) ? 'checked' : '' ?>><label class="form-check-label" for="w1">Botón flotante WhatsApp</label></div>
    <div class="form-check"><input class="form-check-input" type="checkbox" name="whatsapp_on_projects" id="w2" <?= !empty($settings['whatsapp_on_projects']) ? 'checked' : '' ?>><label class="form-check-label" for="w2">WhatsApp en proyectos</label></div>
    <div class="form-check"><input class="form-check-input" type="checkbox" name="whatsapp_on_contact" id="w3" <?= !empty($settings['whatsapp_on_contact']) ? 'checked' : '' ?>><label class="form-check-label" for="w3">WhatsApp en contacto</label></div>
  </div>
  <div class="col-12"><label class="form-label">Dirección</label><textarea class="form-control" name="address" rows="2"><?= e($settings['address'] ?? '') ?></textarea></div>
  <div class="col-12"><label class="form-label">Google Maps (iframe embebido)</label><textarea class="form-control" name="google_maps_embed" rows="4"><?= e($settings['google_maps_embed'] ?? '') ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Facebook URL</label><input class="form-control" name="facebook_url" value="<?= e($settings['facebook_url'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Instagram URL</label><input class="form-control" name="instagram_url" value="<?= e($settings['instagram_url'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">LinkedIn URL</label><input class="form-control" name="linkedin_url" value="<?= e($settings['linkedin_url'] ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">YouTube URL</label><input class="form-control" name="youtube_url" value="<?= e($settings['youtube_url'] ?? '') ?>"></div>
  <div class="col-12"><label class="form-label">Descripción corta del sitio (SEO)</label><textarea class="form-control" name="site_description" rows="2"><?= e($settings['site_description'] ?? '') ?></textarea></div>
  <div class="col-12"><label class="form-label">Horario de atención</label><input class="form-control" name="contact_hours" value="<?= e($settings['contact_hours'] ?? '') ?>"></div>
  <div class="col-12"><button class="btn btn-primary" type="submit">Guardar configuración</button></div>
</form>
