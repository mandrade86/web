<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — Acceso</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4 p-md-5">
            <h1 class="h4 mb-4 text-center">Panel administrativo</h1>
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>
            <form method="post" action="<?= e(url('/admin/login')) ?>">
              <?= \App\Core\Csrf::field() ?>
              <div class="mb-3">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" required autocomplete="username">
              </div>
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password">
              </div>
              <button class="btn btn-primary w-100" type="submit">Entrar</button>
            </form>
            <p class="small text-muted text-center mt-3 mb-0"><a href="<?= e(url('/')) ?>">Volver al sitio</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
