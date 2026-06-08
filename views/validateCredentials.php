<?php
// Iniciar la sesión para poder acceder a $_SESSION
session_start();

// Incluir el controlador de usuarios
require_once("../controllers/usersController.php");

// Verificar si la solicitud es de tipo POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener el nombre de usuario y la contraseña del formulario
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    // Crear una instancia del controlador de usuarios
    $controller = new UsersController();

    // Validar las credenciales del usuario
    $userType = $controller->validateCredentials($usuario, $contraseña);

    // Manejar la respuesta del controlador
    if ($userType) {
        // Redirigir según el tipo de usuario
        if ($userType == 'Administrador') {
            $_SESSION['Administrador'] = true; // Establecer la sesión para el administrador
            header('Location: ../views/adminViews/adminDashboard.php'); // Redirigir al panel de administración
        } elseif ($userType == 'Organizador') {
            $_SESSION['Organizador'] = true; // Establecer la sesión para el organizador
            $_SESSION['usuario_organizador'] = $usuario; // Configurar el usuario en la sesión
            header('Location: ../views/organizerViews/organizerDashboard.php'); // Redirigir al panel del organizador
        }
        
        exit(); // Terminar el script después de la redirección
        
    } else {
        // Si las credenciales son incorrectas
        $_SESSION['error'] = 'Credenciales inválidas.'; // Establecer mensaje de error en la sesión
        header('Location: ../views/login.php'); // Redirigir a la página de inicio de sesión
        exit();
    }
} else {
    // Manejar el caso en que el método no es permitido
    $_SESSION['error'] = "Método no permitido."; // Establecer mensaje de error en la sesión
    header("Location: login.php"); // Redirigir a la página de inicio de sesión
    exit();
}
?>