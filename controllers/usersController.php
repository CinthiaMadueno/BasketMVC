<?php

    /**
     * Define la ruta base de tu proyecto.
     */
    // Verifica si BASE_PATH ya está definida antes de definirla
    if (!defined('BASE_PATH')) {
        define('BASE_PATH', dirname(__DIR__) . '/');
    }
    
    require_once BASE_PATH . 'models/usersModel.php';
    

/**
 * Clase usersController
 * 
 * Esta clase gestiona las operaciones de CRUD (Crear, Leer, Actualizar, Eliminar) para los usuarios.
 */
class UsersController {
    
    /**
     * Instancia del modelo de usuarios.
     * 
     * @var UsersModel
     */
    private $model;

    /**
     * Constructor de la clase.
     * Inicializa una instancia del modelo `UsersModel`.
     */
    public function __construct() {
        $this->model = new UsersModel();
    }
    
    /**
     * Guarda un nuevo usuario en la base de datos.
     * 
     * @param array $datos Los datos del usuario a insertar.
     * @return bool|int true o ID del usuario insertado si es exitoso, false en caso contrario.
     */
    public function addUser($datos) {
        return $this->model->addUser($datos);
    }

    /**
     * Obtiene todos los usuarios desde la base de datos.
     * 
     * @return array|false Lista de usuarios o false si no hay usuarios.
     */
    public function showUsers() {
        $usuarios = $this->model->getUsers();
        return ($usuarios) ? $usuarios : false;
    }

    /**
     * Obtiene un usuario específico por su ID.
     * 
     * @param int $idUsuario El ID del usuario a buscar.
     * @return array|null Datos del usuario o null si no se encuentra.
     */
    public function getUserById($idUsuario) {
        $user = $this->model->getUserById($idUsuario);
        return ($user) ? $user : null;
    }

    // Método para obtener un usuario por su nombre de usuario
    public function getUserByUsername($usuario) {
        return $this->model->getUserByUsername($usuario);
    }

    /**
     * Actualiza los datos de un usuario específico.
     * 
     * @param int $idUsuario El ID del usuario a actualizar.
     * @param array $datos Los nuevos datos del usuario.
     * @return bool true si la actualización fue exitosa, false en caso contrario.
     */
    public function updateUser($idUsuario, $datos) {
        return $this->model->updateUser($idUsuario, $datos);
    }

    /**
     * Elimina un usuario de la base de datos.
     * 
     * @param int $idUsuario El ID del usuario a eliminar.
     * @return bool true si la eliminación fue exitosa, false en caso contrario.
     */
    public function deleteUser($idUsuario) {
        // Llamar al método del modelo para eliminar el usuario
        if ($this->model->deleteUser($idUsuario)) {
            $_SESSION['success'] = "Usuario eliminado con éxito.";
        } else {
            $_SESSION['error'] = "Error al eliminar el usuario.";
        }
        header('Location: ../views/adminViews/users.php');
        exit();
    }

    /**
     * Valida las credenciales de un usuario.
     * 
     * @param string $nombre El nombre del usuario.
     * @param string $contraseña La contraseña del usuario.
     * @return void Redirige según el resultado de la validación.
     */

    public function validateCredentials($usuario, $contraseña) {
        $user = $this->model->validateUser($usuario, $contraseña);
    
        // Verificar si se encontró el usuario
        if ($user != '') {
            // Retornar el tipo de usuario si es válido, de lo contrario, retornar false
            return $user;
        } else {
            // Si el usuario no existe
            return false;
        }
    }
    
}

// Manejar la acción desde la solicitud POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'deleteUser') {
    session_start();
    $controller = new UsersController();
    $idUsuario = intval($_POST['id']); // Asegurar que sea un entero
    $controller->deleteUser($idUsuario);
}
?>
