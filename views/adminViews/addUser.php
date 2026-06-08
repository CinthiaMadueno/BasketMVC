<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * También maneja la creación de un nuevo usuario a través de un formulario POST.
 */

// Inicia la sesión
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
 * Maneja la creación de un nuevo usuario.
 * 
 * Si se recibe una solicitud POST, se recopilan los datos del formulario,
 * se encriptan las contraseñas y se intenta registrar el nuevo usuario
 * utilizando el controlador de usuarios.
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recopilar datos del formulario
    $datos = [
        'nombre' => $_POST['nombre'],
        'rol' => $_POST['rol'],
        'correo' => $_POST['correo'],
        'usuario' => $_POST['usuario'],
        'contrasena' => password_hash($_POST['contrasena'], PASSWORD_DEFAULT), // Encriptar contraseña
    ];

    // Crear una instancia del controlador de usuarios
    $controller = new UserController();
    
    // Intentar insertar el nuevo usuario
    $result = $controller->insertUser ($datos);

    // Verificar el resultado de la inserción
    if ($result) {
        $_SESSION['success'] = 'Usuario registrado con éxito.';
    } else {
        $_SESSION['error'] = 'Error al registrar el usuario.';
    }

    // Redirigir a la página de usuarios
    header('Location: users.php');
    exit();
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-user-plus"></i> Registrar Nuevo Usuario
        </h2>
        <a href="users.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center fw-semibold">
            <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center fw-semibold">
            <?= $_SESSION['error'] ?>
            
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="validateUser.php" method="POST" class="card shadow-sm p-4" style="max-width: 600px; margin: 0 auto;">
        <div class="mb-3">
            <label for="nombre" class="form-label">
                <i class="fas fa-user me-2"></i>Nombre Completo
            </label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="rol" class="form-label">
                <i class="fas fa-id-badge me-2"></i>Rol
            </label>
            <select name="rol" id="rol" class="form-select" required>
                <option value="Administrador">Administrador</option>
                <option value="Organizador">Organizador</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">
                <i class="fas fa-envelope me-2"></i>Correo Electrónico
            </label>
            <input type="email" name="correo" id="correo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="usuario" class="form-label">
                <i class="fas fa-user-tag me-2"></i> Nombre de Usuario
            </label>
            <input type="text" name="usuario" id="usuario" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="contrasena" class="form-label">
                <i class="fas fa-lock"></i> Contraseña
            </label>
            <input type="password" name="contrasena" id="contrasena" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Registrar Usuario</button>
    </form>
</div>

<?php
include_once('./template/footer.php');
?>
