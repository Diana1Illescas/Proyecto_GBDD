<?php
session_start();

// Proteger ruta: solo ESTUDIANTE
if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'ESTUDIANTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

// Debe estar vinculado a un estudiante
if (!isset($_SESSION['id_estudiante']) || !$_SESSION['id_estudiante']) {
    die("Tu usuario no está vinculado a un registro de estudiante (id_estudiante).");
}

require_once __DIR__ . '/../../models/EstudiantePortal.php';
$model = new EstudiantePortal();

$id_estudiante = intval($_SESSION['id_estudiante']);
$username      = htmlspecialchars($_SESSION['username'] ?? 'Estudiante');

// Flash message
$flash = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);

// Cargar perfil desde BD
$perfilResp = $model->obtenerPerfil($id_estudiante);

if (!$perfilResp['ok']) {
    die("Error al cargar perfil: " . print_r($perfilResp['err'] ?? [], true));
}

$perfil = $perfilResp['data'];

if (!$perfil) {
    die("No se encontró el perfil del estudiante.");
}

$nombreCompleto = trim(($perfil['nombres'] ?? '') . ' ' . ($perfil['apellidos'] ?? ''));
$nombreCompleto = $nombreCompleto !== '' ? htmlspecialchars($nombreCompleto) : $username;

$cedula   = htmlspecialchars($perfil['cedula'] ?? '');
$correo   = htmlspecialchars($perfil['correo'] ?? '');
$telefono = htmlspecialchars($perfil['telefono'] ?? '');
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Perfil - Estudiante</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body { background:#0d1117; color:#c9d1d9; }
    .navbar { background:#161b22 !important; border-bottom:1px solid #30363d; }
    .card { background:#161b22; border:1px solid #30363d; }
    h1,h5 { color:#e6edf3; }
    .text-muted { color:#8b949e !important; }
    .form-control, .form-select { background:#0d1117; border:1px solid #30363d; color:#c9d1d9; }
    .form-control:focus, .form-select:focus { border-color:#388bfd; box-shadow:none; }
    .btn-primary { background:#388bfd; border-color:#388bfd; }
    .btn-primary:hover { background:#1f6feb; border-color:#1f6feb; }
    .btn-outline-secondary { border-color:#6e7681; color:#c9d1d9; }
    .btn-outline-secondary:hover { background:#30363d; border-color:#30363d; }
    .badge-soft { background:#0b2f55; border:1px solid #1f6feb; color:#cfe6ff; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold fs-5" href="/sistema-academico/views/estudiante/panel.php">
      <i class="bi bi-mortarboard-fill me-2"></i>Panel Estudiante
    </a>

    <div class="d-flex align-items-center">
      <span class="text-white me-3">
        <i class="bi bi-person-circle me-2"></i><?= $nombreCompleto ?>
      </span>
      <a href="/sistema-academico/controllers/logoutController.php" class="btn btn-outline-secondary btn-sm px-3">
        <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
      </a>
    </div>
  </div>
</nav>

<div class="container py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="mb-1 fw-semibold fs-3">
        <i class="bi bi-person-lines-fill me-3 text-primary"></i>Mi perfil
      </h1>
      <div class="text-muted">Actualiza tu información de contacto.</div>
    </div>

    <a class="btn btn-primary" href="/sistema-academico/views/estudiante/panel.php">
      <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
  </div>

  <?php if ($flash): ?>
    <div class="alert alert-info border-0" style="background:#0b2f55; color:#cfe6ff;">
      <i class="bi bi-info-circle me-2"></i><?= htmlspecialchars($flash) ?>
    </div>
  <?php endif; ?>

  <div class="row g-4">

    <!-- Resumen -->
    <div class="col-lg-4">
      <div class="card p-4 h-100">
        <div class="d-flex align-items-center mb-3">
          <div class="me-3" style="font-size:2.4rem; color:#58a6ff;">
            <i class="bi bi-person-badge"></i>
          </div>
          <div>
            <h5 class="mb-0"><?= $nombreCompleto ?></h5>
            <div class="text-muted small">@<?= $username ?></div>
          </div>
        </div>

        <div class="mb-2">
          <span class="badge badge-soft px-3 py-2">
            <i class="bi bi-card-text me-2"></i>Cédula: <?= $cedula ?: '—' ?>
          </span>
        </div>

        <div class="text-muted small mt-3">
          <i class="bi bi-shield-check me-2"></i>Solo puedes editar correo y teléfono.
        </div>
      </div>
    </div>

    <!-- Formulario -->
    <div class="col-lg-8">
      <div class="card p-4">
        <h5 class="mb-3"><i class="bi bi-pencil-square me-2"></i>Datos de contacto</h5>

        <form method="POST" action="/sistema-academico/controllers/estudiantePerfilController.php">
          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label">Correo</label>
              <input type="email" name="correo" class="form-control"
                     placeholder="tu.correo@ejemplo.com"
                     value="<?= $correo ?>">
            </div>

            <div class="col-md-6">
              <label class="form-label">Teléfono</label>
              <input type="text" name="telefono" class="form-control"
                     placeholder="0991234567"
                     value="<?= $telefono ?>">
            </div>

            <div class="col-12 mt-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-2"></i>Guardar cambios
              </button>

              <a href="/sistema-academico/views/estudiante/panel.php" class="btn btn-outline-secondary px-4">
                Cancelar
              </a>
            </div>

          </div>
        </form>

        <hr style="border-color:#30363d;" class="my-4">

        <div class="text-muted small">
          <i class="bi bi-info-circle me-2"></i>
          Si un campo queda vacío, se guardará vacío (NULL/'' según tu SP). Si quieres evitarlo, validamos en el controller.
        </div>

      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
