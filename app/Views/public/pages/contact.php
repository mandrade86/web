<?php
/** @var ?array $page */
$s = $settings ?? [];
$waOn = ($s['whatsapp_on_contact'] ?? 1) && !empty($s['whatsapp_number']);
?>
<section class="py-5">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <h1 class="h2 mb-3"><?= e($page['title'] ?? 'Contacto') ?></h1>
        <?= $page['body'] ?? '' ?>
        <ul class="list-unstyled small mt-4">
          <?php if (!empty($s['contact_phone'])): ?><li class="mb-2"><strong>Tel.</strong> <?= e($s['contact_phone']) ?></li><?php endif; ?>
          <?php if (!empty($s['contact_email'])): ?><li class="mb-2"><strong>Correo</strong> <a href="mailto:<?= e($s['contact_email']) ?>"><?= e($s['contact_email']) ?></a></li><?php endif; ?>
          <?php if (!empty($s['address'])): ?><li class="mb-2"><strong>Dirección</strong><br><?= nl2br(e($s['address'])) ?></li><?php endif; ?>
          <?php if (!empty($s['contact_hours'])): ?><li class="mb-2"><strong>Horario</strong><br><?= e($s['contact_hours']) ?></li><?php endif; ?>
        </ul>
        <?php if ($waOn): ?>
        <a class="btn text-white" style="background:#25d366" href="<?= e(whatsapp_link($s['whatsapp_number'], $s['whatsapp_default_message'] ?? '')) ?>" target="_blank" rel="noopener">WhatsApp</a>
        <?php endif; ?>
      </div>
      <div class="col-lg-7">
        <?php if (!empty($s['google_maps_embed'])): ?>
        <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow-sm mb-4">
          <?= $s['google_maps_embed'] ?>
        </div>
        <?php endif; ?>
        <?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Gracias, hemos recibido su mensaje.</div><?php endif; ?>
        <?php if (isset($_GET['err'])): ?><div class="alert alert-danger">No se pudo enviar. Revise los campos.</div><?php endif; ?>
        <form method="post" action="<?= e(url('/contacto')) ?>">
          <?= \App\Core\Csrf::field() ?>
          <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre</label>
              <input class="form-control" name="name" required value="<?= e(old('name')) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Correo</label>
              <input type="email" class="form-control" name="email" required value="<?= e(old('email')) ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Teléfono</label>
              <input class="form-control" name="phone" value="<?= e(old('phone')) ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Mensaje</label>
              <textarea class="form-control" name="message" rows="4" required><?= e(old('message')) ?></textarea>
            </div>
            <div class="col-12">
              <button class="btn btn-primary lares-btn px-4" type="submit">Enviar</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
