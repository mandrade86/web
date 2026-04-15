<?php /** @var ?array $member */ $e = $member !== null; ?>
<h1 class="h4 mb-4"><?= $e ? 'Editar miembro' : 'Nuevo miembro' ?></h1>
<form method="post" enctype="multipart/form-data">
  <?= \App\Core\Csrf::field() ?>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="name" required value="<?= e($member['name'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Cargo</label><input class="form-control" name="role_title" value="<?= e($member['role_title'] ?? '') ?>"></div>
    <div class="col-12"><label class="form-label">Biografía</label><textarea class="form-control" name="bio" rows="4"><?= e($member['bio'] ?? '') ?></textarea></div>
    <div class="col-md-6"><label class="form-label">Foto</label><?php if ($e && !empty($member['photo'])): ?><div class="small"><a href="<?= e(upload_url($member['photo'])) ?>" target="_blank">Ver</a></div><input type="hidden" name="photo_current" value="<?= e($member['photo']) ?>"><?php endif; ?><input type="file" class="form-control" name="photo_upload" accept="image/*"></div>
    <div class="col-md-6"><label class="form-label">Orden</label><input class="form-control" type="number" name="sort_order" value="<?= (int)($member['sort_order'] ?? 0) ?>"></div>
    <div class="col-md-6"><label class="form-label">LinkedIn</label><input class="form-control" name="linkedin_url" value="<?= e($member['linkedin_url'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Correo</label><input class="form-control" name="email" value="<?= e($member['email'] ?? '') ?>"></div>
    <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="ia" <?= !$e || !empty($member['is_active']) ? 'checked' : '' ?>><label class="form-check-label" for="ia">Visible en web</label></div></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Guardar</button></div>
  </div>
</form>
<?php if ($e): ?>
<form method="post" class="mt-3" action="<?= e(url('/admin/team/' . (int)$member['id'] . '/delete')) ?>" onsubmit="return confirm('¿Eliminar?');"><?= \App\Core\Csrf::field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button></form>
<?php endif; ?>
