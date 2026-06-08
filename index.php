<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <!-- Logo o título -->
            <a class="navbar-brand d-flex align-items-center" href="/FINAL/">
                <span class="fs-4 fw-bold text-primary">Inicio</span>
            </a>
            <!-- Botón de hamburguesa para dispositivos móviles -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Opciones del menú -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center active text-dark" href="/FINAL/">
                            <i class="fas fa-home me-2 text-primary"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center text-dark" href="views/consultTournaments.php">
                            <i class="fas fa-trophy me-2 text-secondary"></i>Torneos
                        </a>
                    </li>
                    <!-- Botón de Iniciar sesión -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center text-dark" href="views/login.php">
                        <i class="fas fa-sign-in-out me-2 text-primary"></i> Iniciar sesión
                    </a>
                </li>
                </ul>
                
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

    <!-- Contenido principal -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center mb-4">¡Bienvenido a nuestro sitio!</h1>
                <p class="text-center">En este sitio podrás ver los torneos más recientes, consultar sobre equipos y jugadores, y mucho más. Estamos encantados de tenerte con nosotros.</p>
                <div class="d-flex justify-content-center">
                    <a href="./views/consultTournaments.php" class="btn btn-primary btn-lg mx-2">Ver Torneos</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Pie de página -->
    <footer class="mx-auto p-3 text-center">
        <p>&copy; 2024 Todos los derechos reservados.</p>

    </footer>
</body>
</html>
