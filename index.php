<?php
session_start();

// If already logged in, redirect to appropriate page
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['role'] === 'Sector Laboratorio') {
        header("Location: recepcion.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Demo credentials
    $users = [
        'admin' => ['password' => 'admin123', 'role' => 'Administrador General'],
        'laboratorio' => ['password' => 'lab123', 'role' => 'Sector Laboratorio'],
        'confimed' => ['password' => 'confi123', 'role' => 'Sector Confimed']
    ];

    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        
        if ($users[$username]['role'] === 'Sector Laboratorio') {
            header("Location: recepcion.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - CONFIMED</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">

    <div class="login-card">
        <div class="login-logo">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-3">
                <rect width="24" height="24" rx="6" fill="#0f4c81"/>
                <path d="M12 6V18M6 12H18" stroke="white" stroke-width="3" stroke-linecap="round"/>
                <circle cx="12" cy="12" r="3" fill="#00a896"/>
            </svg>
            <h2>CONFIMED</h2>
            <p>Sistema de Gestión Contable Online</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2" role="alert" style="font-size: 0.85rem;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold" style="font-size: 0.85rem; color: var(--text-dark);">Usuario</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="username" id="username" class="form-control form-control-custom border-start-0" placeholder="admin" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label fw-semibold mb-0" style="font-size: 0.85rem; color: var(--text-dark);">Contraseña</label>
                    <a href="#" class="text-decoration-none" style="font-size: 0.8rem; color: var(--primary-color);">¿La olvidaste?</a>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="password" class="form-control form-control-custom border-start-0" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-custom mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i> Ingresar al Sistema
            </button>
        </form>

        <div class="mt-4 p-3 rounded bg-light" style="font-size: 0.75rem; border: 1px dashed rgba(0,0,0,0.1);">
            <div class="fw-bold mb-1 text-primary"><i class="bi bi-info-circle-fill me-1"></i> Credenciales de la Demo:</div>
            <ul class="list-unstyled mb-0 text-muted ps-1">
                <li><strong class="text-dark">Admin:</strong> admin / admin123</li>
                <li><strong class="text-dark">Laboratorio:</strong> laboratorio / lab123</li>
                <li><strong class="text-dark">Confimed:</strong> confimed / confi123</li>
            </ul>
        </div>
    </div>

</body>
</html>
