
<?php
// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

require_once BASE_PATH . 'config/DataBase.php';

/**
 * Modelo para gestionar los usuarios en la base de datos.
 */
class UsersModel {

    /**
     * Instancia de PDO para la conexión a la base de datos.
     *
     * @var PDO
     */
    public $PDO;

    /**
     * Constructor de la clase.
     * Establece la conexión a la base de datos utilizando la clase DataBase.
     */
    public function __construct() {
        $conection = new DataBase();
        $this->PDO = $conection->connect();
    }

    /**
     * Inserta un nuevo usuario en la base de datos.
     * 
     * @param array $datos Los datos del usuario a insertar.
     * 
     * @return bool|int true si la inserción fue exitosa, false si ocurrió un error.
     *                   Devuelve el ID del usuario insertado si es exitoso.
     */
    public function addUser($datos) {
        $query = "INSERT INTO usuarios
                (nombre, rol, correo, usuario, contrasena) 
                VALUES 
                (:nombre, :rol, :correo, :usuario, :contrasena)";
        $stmt = $this->PDO->prepare($query);

        // Vinculamos los parámetros a los valores
        foreach ($datos as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        return ($stmt->execute()) ? $this->PDO->lastInsertId() : false;
    }

    /**
     * Obtiene todos los usuarios de la base de datos.
     * 
     * @return array Lista de usuarios con los campos: idUsuario, nombre, rol.
     */
    public function getUsers() {
        $query = "SELECT * FROM usuarios";
        $stmt = $this->PDO->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

    /**
     * Obtiene un usuario específico de la base de datos por su ID.
     * 
     * @param int $idUsuario El ID del usuario a obtener.
     * 
     * @return array|null Los datos del usuario si se encuentra, o null si no se encuentra.
     */
    public function getUserById($id) {
        $sql = "SELECT * FROM usuarios WHERE idUsuario = :id";
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // Devuelve los datos como un array asociativo
    }

    // Obtener usuario por nombre de usuario
    public function getUserByUsername($usuario) {
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1"; // Ajusta el nombre de la tabla y la columna según tu base de datos
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC); // Retorna un array asociativo con los datos del usuario, o false si no se encuentra
    }

    /**
     * Actualiza los datos de un usuario en la base de datos.
     * 
     * @param int $idUsuario El ID del usuario a actualizar.
     * @param array $datos Los datos a actualizar.
     * 
     * @return bool true si la actualización fue exitosa, false si ocurrió un error.
     */
    public function updateUser($idUsuario, $datos) {
        // Construir la consulta base
        $query = "UPDATE usuarios SET 
            usuario = :usuario, 
            nombre = :nombre, 
            rol = :rol, 
            correo = :correo";
        
        // Solo agregar contraseña si se proporciona
        if (isset($datos['contrasena'])) {
            $query .= ", contrasena = :contrasena";
        }
        
        $query .= " WHERE idUsuario = :idUsuario";
        
        $stmt = $this->PDO->prepare($query);
        
        // Vincular parámetros obligatorios
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        $stmt->bindParam(":usuario", $datos['usuario'], PDO::PARAM_STR);
        $stmt->bindParam(":nombre", $datos['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(":rol", $datos['rol'], PDO::PARAM_STR);
        $stmt->bindParam(":correo", $datos['correo'], PDO::PARAM_STR);
        
        // Vincular la contraseña solo si está en los datos
        if (isset($datos['contrasena'])) {
            $stmt->bindParam(":contrasena", $datos['contrasena'], PDO::PARAM_STR);
        }
        
        return $stmt->execute();
    }    
    
    /**
     * Elimina un usuario de la base de datos.
     * 
     * @param int $idUsuario El ID del usuario a eliminar.
     * 
     * @return bool true si la eliminación fue exitosa, false si ocurrió un error.
     */
    public function deleteUser($idUsuario) {
        $query = "DELETE FROM usuarios WHERE idUsuario = :idUsuario";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idUsuario', $idUsuario, PDO::PARAM_INT);
    
        return $stmt->execute();
    }    

    /**
     * Valida las credenciales de un usuario.
     * 
     * @param string $usuario El nombre del usuario.
     * @param string $contraseña La contraseña del usuario.
     * @return string|null El rol del usuario si las credenciales son válidas, null en caso contrario.
     */
    public function validateUser($usuario, $contraseña) {
        // Usamos 'contrasena' ya que ese es el nombre de la columna en la base de datos
        $query = "SELECT contrasena, rol FROM usuarios WHERE usuario = :usuario";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
        $stmt->execute();
    
        // Obtenemos los datos del usuario
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($result && password_verify($contraseña, $result['contrasena'])) {
            // Si la contraseña coincide, retornamos el rol del usuario
            return $result['rol'];
        }
    
        // Si no coincide, retornamos null
        return null;
    }    

}
?>
