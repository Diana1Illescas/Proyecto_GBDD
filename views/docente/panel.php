<?php
session_start();

// Proteger ruta: solo DOCENTE
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'DOCENTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Docente');
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Docente - Sistema Académico</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" 
          rel="stylesheet">

    <style>
        body {
            background-color: #0d1117;
            color: #c9d1d9;
        }
        .navbar {
            background-color: #161b22 !important;
            border-bottom: 1px solid #30363d;
        }
        .card {
            background-color: #161b22;
            border: 1px solid #30363d;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4) !important;
        }
        .card-icon {
            font-size: 2.8rem;
            color: #58a6ff;
            margin-bottom: 1rem;
        }
        .btn-primary {
            background-color: #388bfd;
            border-color: #388bfd;
        }
        .btn-primary:hover {
            background-color: #1f6feb;
            border-color: #1f6feb;
        }
        .btn-secondary {
            background-color: #6e7681;
            border-color: #6e7681;
        }
        h1, h5 {
            color: #e6edf3;
        }
        .text-muted {
            color: #8b949e !important;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold fs-5" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>
                Panel Docente
            </a>

            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="bi bi-person-circle me-2"></i>
                    <?php echo $username; ?>
                </span>
                <a href="/sistema-academico/controllers/logoutController.php" 
                   class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="mb-0 fw-semibold fs-3">
                <i class="bi bi-speedometer2 me-3 text-primary"></i>
                Panel del Docente
            </h1>
        </div>

        <div class="row g-4">
            <!-- Cursos asignados -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-journal-bookmark-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Mis cursos</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Consulta los cursos que tienes asignados por periodo y paralelo.
                        </p>
                        <a href="/sistema-academico/controllers/docenteController.php?action=cursos" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Ver cursos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Registro de calificaciones -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-clipboard-check card-icon"></i>
                        <h5 class="card-title fw-semibold">Calificaciones</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Registro y actualización de notas de los estudiantes por curso.
                        </p>
                        <a href="/sistema-academico/controllers/calificacionesController.php?action=index" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Registrar notas
                        </a>
                    </div>
                </div>
            </div>

            <!-- Lista de estudiantes -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-people-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Estudiantes</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Listado de estudiantes por curso, asistencia y observaciones básicas.
                        </p>
                        <a href="/sistema-academico/controllers/docenteController.php?action=estudiantes" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Ver estudiantes
                        </a>
                    </div>
                </div>
            </div>

            <!-- Perfil docente / configuración -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-gear-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Mi perfil</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Actualiza tus datos básicos y credenciales del sistema.
                        </p>
                        <a href="/sistema-academico/views/docente/perfil.php" 
                           class="btn btn-secondary mt-3">
                            <i class="bi bi-person-lines-fill me-2"></i>Gestionar perfil
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
