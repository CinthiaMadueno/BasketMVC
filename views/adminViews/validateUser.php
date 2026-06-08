<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * 
 * Este script maneja la creación y actualización de usuarios, validando los datos del formulario
 * y utilizando un controlador para realizar las operaciones correspondientes en la base de datos.
 */

// Iniciar la sesión
session_start();

/**
 * Verifica si el usuario es administrador.
 * Si no se encuentra la variable de sesión 'Administrador', 
 * se redirige al usuario a la página de inicio de sesión.
 */
if (!isset($_SESSION['Administrador'])) {
    // Si no es administrador, redirigir al login
    header('Location: ../login.php');
    exit();
}

// Incluir el controlador de usuarios
require_once('../../controllers/usersController.php');

// Crear una instancia del controlador de usuarios
$controller = new usersController();

/**
 * Maneja la solicitud POST para crear o actualizar un usuario.
 * 
 * Valida los datos del formulario, maneja la creación o actualización del usuario
 * y redirige al listado de usuarios con un mensaje de éxito o error.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validación de datos del formulario
    $errors = [];

    // Validar campos de texto
    if (empty($_POST['nombre'])) {
        $errors[] = "El nombre completo es obligatorio.";
    }

    if (empty($_POST['rol'])) {
        $errors[] = "El rol es obligatorio.";
    }

    if (empty($_POST['correo'])) {
        $errors[] = "El correo electrónico es obligatorio.";
    }

    if (empty($_POST['usuario'])) {
        $errors[] = "El nombre de usuario es obligatorio.";
    }

    // Obtener el ID del usuario (si existe)
    $id = isset($_POST['id']) ? $_POST['id'] : null;

    // La contraseña es obligatoria solo si es una creación
    if (!$id && empty($_POST['contrasena'])) {
        $errors[] = "La contraseña es obligatoria para nuevos usuarios.";
    }

    // Si existen errores, los guardamos en la sesión y redirigimos de vuelta al formulario
    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        header('Location: ' . ($id ? 'editUser .php' : 'addUser .php'));
        exit();
    }

    // Datos del usuario (preparamos los datos para la inserción o actualización)
    $userData = [
        'nombre' => $_POST['nombre'],
        'rol' => $_POST['rol'],
        'correo' => $_POST['correo'],
        'usuario' => $_POST['usuario'],
    ];

    // Si se proporciona una contraseña, la incluimos (encriptada)
    if (!empty($_POST['contrasena'])) {
        $userData['contrasena'] = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    }

    // Si estamos editando un usuario
    if ($id) {
        // Llamar al método para actualizar el usuario
        $controller->updateUser ($id, $userData);
    } else {
        // Si no estamos actualizando, estamos agregando un nuevo usuario
        $controller->addUser ($userData);
    }

    // Redirigir al listado de usuarios con un mensaje de éxito
    $_SESSION['success'] = $id ? 'Usuario actualizado con éxito.' : 'Usuario agregado con éxito.';
    header('Location: users.php');
    exit();
}
?>