<?php

require_once('../../config/DataBase.php');

/**
 * Clase DayModel
 * 
 * Modelo para gestionar las jornadas (días) de un torneo.
 * Proporciona métodos para obtener, agregar, actualizar y verificar jornadas.
 */
class DayModel {
    private $PDO;

    /**
     * Constructor de la clase DayModel.
     * 
     * Inicializa la conexión a la base de datos.
     */
    public function __construct() {
        $connection = new DataBase();
        $this->PDO = $connection->connect();
    }

    /**
     * Método para obtener todos los torneos.
     * 
     * @return array Lista de torneos con sus IDs y nombres.
     */
    public function getTournaments() {
        $stmt = $this->PDO->prepare("SELECT idTorneo, nombre FROM torneos");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los registros
    }

    /**
     * Método para registrar un nuevo día (jornada).
     * 
     * @param string $name Nombre de la jornada.
     * @param string $date Fecha de la jornada.
     * @param int $idTorneo ID del torneo al que pertenece la jornada.
     * @return bool Retorna true si la inserción fue exitosa, false si ya existe una jornada con el mismo nombre o fecha.
     */
    public function addDay($name, $date, $idTorneo) {
        // Verificar si ya existe una jornada con el mismo nombre o fecha para el torneo
        $checkStmt = $this->PDO->prepare(
            "SELECT COUNT(*) 
            FROM jornadas 
            WHERE (nombre = ? OR fecha = ?) AND idTorneo = ?"
        );
        $checkStmt->execute([$name, $date, $idTorneo]);
        $exists = $checkStmt->fetchColumn();

        if ($exists > 0) {
            return false; // Jornada con el mismo nombre o fecha ya existe
        }

        // Insertar la nueva jornada
        $stmt = $this->PDO->prepare(
            "INSERT INTO jornadas (nombre, fecha, idTorneo) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $date, $idTorneo]); // Pasar parámetros en un array

        return $stmt->rowCount() > 0; // Retorna true si la inserción fue exitosa
    }

    /**
     * Método para obtener todas las jornadas para un torneo específico.
     * 
     * @param int $idTorneo ID del torneo.
     * @return array Lista de jornadas para el torneo especificado.
     */
    public function getDays($idTorneo) {
        $stmt = $this->PDO->prepare("SELECT * FROM jornadas WHERE idTorneo = ? ORDER BY fecha ASC");
        $stmt->execute([$idTorneo]); // Pasar el parámetro como un array
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los registros
    }

    /**
     * Método para obtener una jornada por su ID.
     * 
     * @param int $idJornada ID de la jornada.
     * @return array Detalles de la jornada.
     */
    public function getDayById($idJornada) {
        // Obtener jornada por ID
        $query = "SELECT * FROM jornadas WHERE idJornada = :idJornada";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idJornada', $idJornada, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }    

    /**
     * Método para actualizar una jornada existente.
     * 
     * @param int $idJornada ID de la jornada a actualizar.
     * @param string $nombre Nuevo nombre de la jornada.
     * @param string $fecha Nueva fecha de la jornada.
     * @param int $idTorneo ID del torneo al que pertenece la jornada.
     * @return bool Retorna true si la actualización fue exitosa, false si ya existe una jornada con el mismo nombre o fecha.
     */
    public function updateDay($idJornada, $nombre, $fecha, $idTorneo) {
        // Verificar si ya existe una jornada con el mismo nombre o fecha para el torneo (excluyendo la jornada actual)
        $checkStmt = $this->PDO->prepare(
            "SELECT COUNT(*) 
            FROM jornadas 
            WHERE (nombre = :nombre OR fecha = :fecha) 
            AND idTorneo = :idTorneo 
            AND idJornada != :idJornada"
        );
        $checkStmt->execute([':nombre' => $nombre, ':fecha' => $fecha, ':idTorneo' => $idTorneo, ':idJornada' => $idJornada]);
        $exists = $checkStmt->fetchColumn();
    
        if ($exists > 0) {
            return false; // Jornada con el mismo nombre o fecha ya existe
        }
    
        // Actualizar jornada
        $query = "UPDATE jornadas SET nombre = :nombre, fecha = :fecha WHERE idJornada = :idJornada";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idJornada', $idJornada, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);
        
        return $stmt->execute(); // Retorna true si la actualización fue exitosa
    }

    public function deleteDay($idJornada) {
        try {
            $query = $this->PDO->prepare("DELETE FROM jornadas WHERE idJornada = :idJornada");
            $query->bindParam(':idJornada', $idJornada, PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            // Manejar errores (log, throw, etc.)
            return false;
        }
    }
}

?>