<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir la configuración de la base de datos
require_once BASE_PATH . 'config/DataBase.php';

/**
 * Clase GroupModel
 * 
 * Modelo para gestionar los grupos en un torneo.
 * Proporciona métodos para agregar, obtener, actualizar y eliminar grupos.
 */
class GroupModel {
    private $idGrupo;
    private $nombreGrupo;
    private $categoria;
    private $idTorneo;
    private $PDO;

    /**
     * Constructor de la clase GroupModel.
     * 
     * Inicializa la conexión a la base de datos.
     */
    public function __construct() {
        $conection = new DataBase();
        $this->PDO = $conection->connect();
    }

    /**
     * Método para agregar un nuevo grupo.
     * 
     * @param array $data Datos del grupo a agregar.
     * @return bool Retorna true si se insertó correctamente, false en caso de error.
     */
    public function addGroup($data) {
        // Acceder a los valores del arreglo $data
        $nombreGrupo = $data['nombreGrupo'];
        $categoria = $data['categoria'];
        $idTorneo = $data['idTorneo'];

        // Definir la consulta SQL para insertar el grupo
        $query = "INSERT INTO grupos (nombreGrupo, categoria, idTorneo) VALUES (:nombreGrupo, :categoria, :idTorneo)";
        
        // Preparar la consulta
        $stmt = $this->PDO->prepare($query);

        // Bind de parámetros
        $stmt->bindParam(':nombreGrupo', $nombreGrupo, PDO::PARAM_STR);
        $stmt->bindParam(':categoria', $categoria, PDO::PARAM_STR);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            return true; // Si se insertó correctamente
        } else {
            return false; // Si ocurrió un error
        }
    }

    /**
     * Método para obtener grupos por torneo.
     * 
     * @param int $idTorneo ID del torneo del cual se desean obtener los grupos.
     * @return array Lista de grupos asociados al torneo.
     */
    public function getGroupsByTournament($idTorneo) {
        $query = "SELECT * FROM grupos WHERE idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Método para obtener un grupo por su ID.
     * 
     * @param int $idGrupo ID del grupo que se desea obtener.
     * @return array Detalles del grupo.
     */
    public function getGroupById($idGrupo) {
        $sql = "SELECT * FROM grupos WHERE idGrupo = :idGrupo";
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindParam(':idGrupo', $idGrupo);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Método para actualizar un grupo existente.
     * 
     * @param int $idGrupo ID del grupo a actualizar.
     * @param array $data Nuevos datos del grupo.
     * @return bool Retorna true si la actualización fue exitosa, false en caso contrario.
     */
    public function updateGroup($idGrupo, $data) {
        $sql = "UPDATE grupos SET nombreGrupo = :nombreGrupo, categoria = :categoria WHERE idGrupo = :idGrupo";
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindParam(':nombreGrupo', $data['nombreGrupo']);
        $stmt->bindParam(':categoria', $data['categoria']);
        $stmt->bindParam(':idGrupo', $idGrupo);

        return $stmt->execute();
    }

    /**
     * Método para eliminar un grupo.
     * 
     * @param int $idGrupo ID del grupo a eliminar.
     * @return bool Retorna true si la eliminación fue exitosa, false en caso contrario.
     */
    public function deleteGroup($idGrupo) {
        $query = "DELETE FROM grupos WHERE idGrupo = :idGrupo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idGrupo', $idGrupo , PDO::PARAM_INT);
    
        return $stmt->execute();
    } 

    /**
     * Método para obtener las categorías de grupos por torneo.
     * 
     * @param int $idTorneo ID del torneo del cual se desean obtener las categorías.
     * @return array Lista de categorías distintas asociadas al torneo.
     */
    public function getCategoriesByTournament($idTorneo) {
        $query = "SELECT DISTINCT categoria FROM grupos WHERE idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
