<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * 
 * También incluye el encabezado de la plantilla y maneja la obtención de detalles de un usuario
 * a partir de su ID proporcionado en la URL.
 */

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

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Incluir el controlador de usuarios
require_once('../../controllers/usersController.php');

/**
 * Obtener el ID del usuario desde la URL.
 * 
 * Se verifica si el ID está presente en la URL. Si está presente, se intenta
 * obtener los detalles del usuario correspondiente. Si no se encuentra el usuario,
 * se redirige a la página de usuarios con un mensaje de error.
 */
$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    // Crear una instancia del controlador de usuarios
    $controller = new usersController();
    
    // Obtener detalles del usuario desde el controlador
    $usuario = $controller->getUserById($id);

    if (!$usuario) {
        // Si no se encuentra el usuario, redirigir a la página de usuarios
        $_SESSION['error'] = 'Usuario no encontrado.';
        header('Location: users.php');
        exit();
    }
} else {
    // Si no hay ID en la URL, redirigir a la página de usuarios
    $_SESSION['error'] = 'ID de usuario inválido.';
    header('Location: users.php');
    exit();
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-user-circle me-2"></i>Detalles del Usuario</h2>
        <a href="users.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center fw-semibold">
            <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center fw-semibold">
            <i class="fas fa-times-circle me-2"></i><?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form class="card shadow-sm p-4" style="max-width: 600px; margin: 0 auto;">
        <div class="mb-3">
            <label for="nombre" class="form-label">
                <i class="fas fa-user me-2"></i>Nombre Completo
            </label>
            <input type="text" id="nombre" class="form-control bg-light" value="<?= htmlspecialchars($usuario['nombre']) ?>" disabled>
        </div>
        <div class="mb-3">
            <label for="rol" class="form-label">
                <i class="fas fa-id-badge me-2"></i>Rol
            </label>
            <input type="text" id="rol" class="form-control bg-light" value="<?= htmlspecialchars($usuario['rol']) ?>" disabled>
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">
                <i class="fas fa-envelope me-2"></i>Correo Electrónico
            </label>
            <input type="email" id="correo" class="form-control bg-light" value="<?= htmlspecialchars($usuario['correo']) ?>" disabled>
        </div>
        <div class="mb-3">
            <label for="usuario" class="form-label">
                <i class="fas fa-user-tag me-2"></i>Nombre de Usuario
            </label>
            <input type="text" id="usuario" class="form-control bg-light" value="<?= htmlspecialchars($usuario['usuario']) ?>" disabled>
        </div>
    </form>
</div>


<?php
include_once('./template/footer.php');
?>


getUserById