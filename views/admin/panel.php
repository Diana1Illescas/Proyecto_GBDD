<?php
session_start();

// Proteger ruta: solo ADMIN
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Administrador');
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Sistema Académico</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">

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
            color: #388bfd;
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
                Sistema Académico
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
                Panel de Administración
            </h1>
        </div>

        <div class="row g-4">
            <!-- Usuarios -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-people-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Usuarios</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Gestión completa de cuentas: docentes, estudiantes y administradores.
                        </p>
                        <a href="/sistema-academico/views/admin/usuarios.php" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Gestionar usuarios
                        </a>
                    </div>
                </div>
            </div>
                        <!-- Estudiantes -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-mortarboard-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Estudiantes</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Registro y actualización de datos de los estudiantes.
                        </p>
                        <a href="/sistema-academico/views/admin/estudiantes.php" 
                        class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Gestionar estudiantes
                        </a>
                    </div>
                </div>
            </div>

                        <!-- Carreras -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-diagram-3-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Carreras</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Gestión de las carreras y programas académicos.
                        </p>
                        <a href="/sistema-academico/views/admin/carreras.php"
                        class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Gestionar carreras
                        </a>
                    </div>
                </div>
            </div>

                        <!-- Carreras -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-diagram-3-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Periodos</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Gestión de periodos.
                        </p>
                        <a href="/sistema-academico/views/admin/periodos.php"
                        class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Gestionar carreras
                        </a>
                    </div>
                </div>
            </div>



            <!-- Cursos -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-journal-bookmark-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Cursos</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Registro, edición y control de estado de cursos y materias.
                        </p>
                        <a href="/sistema-academico/views/admin/cursos.php" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Gestionar cursos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Asignaciones -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-person-gear card-icon"></i>
                        <h5 class="card-title fw-semibold">Asignaciones Cursos</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Asignar cursos a cada carrera.
                        </p>
                        <a href="/sistema-academico/views/admin/carrera_curso.php" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Asignar cursos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Asignaciones -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-person-gear card-icon"></i>
                        <h5 class="card-title fw-semibold">Asignaciones</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Asignar docentes a cursos y gestionar grupos / paralelos.
                        </p>
                        <a href="/sistema-academico/views/admin/asignaciones.php" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Asignar cursos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Matrículas -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-person-plus-fill card-icon"></i>
                        <h5 class="card-title fw-semibold">Matrículas</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Proceso de matrícula por periodo, carrera y estudiante.
                        </p>
                        <a href="/sistema-academico/views/admin/matriculas.php" 
                           class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-right-circle me-2"></i>Gestionar matriculas
                        </a>
                    </div>
                </div>
            </div>

            <!-- Auditoría -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow h-100 border-0">
                    <div class="card-body text-center d-flex flex-column">
                        <i class="bi bi-shield-check card-icon"></i>
                        <h5 class="card-title fw-semibold">Auditoría</h5>
                        <p class="card-text text-muted flex-grow-1 small">
                            Registro de acciones, accesos y modificaciones en el sistema.
                        </p>
                        <a href="/sistema-academico/views/admin/auditoria.php" 
                           class="btn btn-secondary mt-3">
                            <i class="bi bi-eye me-2"></i>Ver auditoria
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous"></script>
</body>
</html>