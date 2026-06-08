<?php
/**
 * Incluye el encabezado de la plantilla y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 */

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Iniciar la sesión
session_start();

/**
 * Verifica si el usuario es administrador.
 * Si no se encuentra la variable de sesión 'Administrador', 
 * se redirige al usuario a la página de inicio de sesión.
 */
if (!isset($_SESSION['Administrador'])) {
    // Redirigir al login si no es administrador
    header('Location: ../login.php');
    exit();
}
?>
   <div class="container mt-5 text-center">
        <h1 class="display-4">¡Bienvenido al Dashboard de Administración!</h1>
        <p class="lead">Utiliza el menú de navegación para gestionar usuarios y torneos de manera sencilla.</p>
        <div class="mt-4">
            <a href="users.php" class="btn btn-primary btn-lg">
                <i class="fas fa-users me-2"></i>Gestionar Usuarios
            </a>
            <a href="tournaments.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-trophy me-2"></i>Gestionar Torneos
            </a>
        </div>
    </div>


<?php
    include_once('./template/footer.php');
?>
