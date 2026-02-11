<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$msg = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cambiar contraseña</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#0d1117;color:#c9d1d9}
    .card{background:#161b22;border:1px solid #30363d}
    .btn-primary{background:#388bfd;border-color:#388bfd}
    .btn-primary:hover{background:#1f6feb;border-color:#1f6feb}
  </style>
</head>
<body>
  <div class="container py-5" style="max-width:520px;">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-2">Debes cambiar tu contraseña</h4>
        <p class="text-muted mb-4">Por seguridad, el sistema requiere que establezcas una nueva clave.</p>

        <?php if ($msg): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="POST" action="/sistema-academico/controllers/cambiarPasswordController.php">
          <div class="mb-3">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" name="password1" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirmar contraseña</label>
            <input type="password" name="password2" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Guardar nueva contraseña</button>
        </form>

      </div>
    </div>
  </div>
</body>
</html>
