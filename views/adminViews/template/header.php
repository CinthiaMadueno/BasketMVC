<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <!-- Logo o título -->
            <a class="navbar-brand d-flex align-items-center" href="/FINAL/views/adminViews/adminDashboard.php">
                <span class="fs-4 fw-bold text-primary">Admin Dashboard</span>
            </a>
            <!-- Botón de hamburguesa para dispositivos móviles -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Opciones del menú -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center active text-dark" href="/FINAL/views/adminViews/adminDashboard.php">
                            <i class="fas fa-home me-2 text-primary"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center text-dark" href="users.php">
                            <i class="fas fa-users me-2 text-secondary"></i>Usuarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center text-dark" href="tournaments.php">
                            <i class="fas fa-trophy me-2 text-warning"></i>Torneos
                        </a>
                    </li>
                </ul>
                <!-- Botón de cierre de sesión -->
                <form action="../logout.php" method="POST">
                    <button type="submit" class="btn btn-outline-danger ms-3 d-flex align-items-center">
                        <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
