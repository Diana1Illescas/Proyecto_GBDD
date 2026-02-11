<?php
session_start();
$error = $_SESSION['error_login'] ?? '';
unset($_SESSION['error_login']);

$username = htmlspecialchars($_SESSION['username_attempt'] ?? ''); // Opcional: mantener el usuario si falló
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema Académico</title>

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
            background: linear-gradient(135deg, #0d1117 0%, #161b22 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c9d1d9;
        }
        .login-container {
            max-width: 420px;
            width: 100%;
            padding: 2.5rem;
        }
        .card {
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .form-control {
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: #c9d1d9;
        }
        .form-control:focus {
            border-color: #388bfd;
            box-shadow: 0 0 0 0.25rem rgba(56, 139, 253, 0.25);
        }
        .btn-primary {
            background-color: #388bfd;
            border-color: #388bfd;
            padding: 0.75rem;
            font-weight: 500;
        }
        .btn-primary:hover {
            background-color: #1f6feb;
            border-color: #1f6feb;
        }
        .text-primary {
            color: #388bfd !important;
        }
        .alert-danger {
            background-color: #490c10;
            border-color: #7c1c24;
            color: #ffcccc;
        }
        .icon-brand {
            font-size: 3.2rem;
            color: #388bfd;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="card p-4 p-md-5">
            <div class="text-center mb-4">
                <i class="bi bi-mortarboard-fill icon-brand mb-3"></i>
                <h2 class="fw-semibold mb-1">Sistema Académico</h2>
                <p class="text-muted small">Plataforma de gestión universitaria</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <form action="/sistema-academico/controllers/loginController.php" method="POST">
                <div class="mb-4">
                    <label for="username" class="form-label fw-medium">Usuario o correo institucional</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-dark border-end-0">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" 
                               class="form-control" 
                               id="username" 
                               name="username" 
                               value="<?php echo $username; ?>" 
                               placeholder="ejemplo@universidad.edu.ec"
                               required 
                               autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-medium">Contraseña</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-dark border-end-0">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               placeholder="••••••••"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Iniciar Sesión
                </button>

                <!-- Opcional: enlaces de recuperación -->
                <div class="text-center mt-4">
                    <small class="text-muted">
                        <a href="#" class="text-primary text-decoration-none">¿Olvidaste tu contraseña?</a>
                    </small>
                </div>
            </form>
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">
                © <?php echo date('Y'); ?> Sistema Académico - Universidad
            </small>
        </div>
    </div>

    <!-- Bootstrap JS (para tooltips, etc. si lo necesitas después) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous"></script>
</body>
</html>