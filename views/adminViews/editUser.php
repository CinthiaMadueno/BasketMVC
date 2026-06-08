<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * 
 * También incluye el encabezado de la plantilla y maneja la obtención y actualización
 * de detalles de un usuario a partir de su ID proporcionado en la URL.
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
 * obtener los detalles del usuario correspondiente. Si no se encuentra el ID,
 * se redirige a la página de usuarios con un mensaje de error.
 */
$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    // Obtener detalles del usuario desde el controlador
    $controller = new usersController();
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

/**
 * Manejar el envío del formulario para actualizar los detalles del usuario.
 * 
 * Si se recibe una solicitud POST, se recopilan los datos del formulario,
 * se actualizan los detalles del usuario y se redirige a la página de usuarios
 * con un mensaje de éxito o error según el resultado de la operación.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recopilar datos actualizados del formulario
    $datosActualizados = [
        'idUsuario' => $id,
        'nombre' => $_POST['nombre'],
        'rol' => $_POST['rol'],
        'correo' => $_POST['correo'],
        'usuario' => $_POST['usuario'],
    ];
    
    // Si se proporciona una nueva contraseña, encriptarla
    if (!empty($_POST['contrasena'])) {
        $datosActualizados['contrasena'] = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    }
    
    // Intentar actualizar el usuario
    $resultado = $controller->updateUser ($datosActualizados);

    if ($resultado) {
        // Si la actualización es exitosa, redirigir con mensaje de éxito
        $_SESSION['success'] = 'Usuario actualizado con éxito.';
        header('Location: users.php');
        exit();
    } else {
        // Si hay un error al actualizar, establecer mensaje de error
        $_SESSION['error'] = 'Error al actualizar el usuario.';
    }
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-user-edit me-2"></i>Editar Usuario</h2>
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

    <form action="validateUser.php" method="POST" class="card shadow-sm p-4" style="max-width: 600px; margin: 0 auto;">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
        <div class="mb-3">
            <label for="nombre" class="form-label">
                <i class="fas fa-user me-2"></i>Nombre Completo
            </label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="rol" class="form-label">
                <i class="fas fa-id-badge me-2"></i>Rol
            </label>
            <select name="rol" id="rol" class="form-select" required>
                <option value="Administrador" <?= $usuario['rol'] === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
                <option value="Organizador" <?= $usuario['rol'] === 'Organizador' ? 'selected' : '' ?>>Organizador</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">
                <i class="fas fa-envelope me-2"></i>Correo Electrónico
            </label>
            <input type="email" name="correo" id="correo" class="form-control" value="<?= htmlspecialchars($usuario['correo']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="usuario" class="form-label">
                <i class="fas fa-user-tag me-2"></i>Nombre de Usuario
            </label>
            <input type="text" name="usuario" id="usuario" class="form-control" value="<?= htmlspecialchars($usuario['usuario']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="contrasena" class="form-label">
                <i class="fas fa-lock me-2"></i>Contraseña (Dejar en blanco para no cambiar)
            </label>
            <input type="password" name="contrasena" id="contrasena" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-save me-2"></i>Actualizar Usuario
        </button>
    </form>
</div>


<?php
    include_once('./template/footer.php');
?>
