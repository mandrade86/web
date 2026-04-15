<?php /** @var ?array $user */ $e = $user !== null; ?>
<h1 class="h4 mb-4"><?= $e ? 'Editar usuario' : 'Nuevo usuario' ?></h1>
<form method="post">
  <?= \App\Core\Csrf::field() ?>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="name" required value="<?= e($user['name'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Correo</label><input class="form-control" type="email" name="email" required value="<?= e($user['email'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Contraseña <?= $e ? '(dejar vacío para no cambiar)' : '' ?></label><input class="form-control" type="password" name="password" <?= $e ? '' : 'required minlength="8"' ?>></div>
    <div class="col-md-6"><label class="form-label">Rol</label>
      <select class="form-select" name="role">
        <option value="admin" <?= (!$e || ($user['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Administrador</option>
        <option value="editor" <?= ($e && ($user['role'] ?? '') === 'editor') ? 'selected' : '' ?>>Editor</option>
      </select>
    </div>
    <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="ac" <?= !$e || !empty($user['is_active']) ? 'checked' : '' ?>><label class="form-check-label" for="ac">Activo</label></div></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Guardar</button></div>
  </div>
</form>
<?php if ($e): ?>
<form method="post" class="mt-3" action="<?= e(url('/admin/users/' . (int)$user['id'] . '/delete')) ?>" onsubmit="return confirm('¿Eliminar usuario?');"><?= \App\Core\Csrf::field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button></form>
<?php endif; ?>
