<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir el modelo de días
require_once BASE_PATH . 'models/dayModel.php';

/**
 * Clase DaysController
 * 
 * Controlador para gestionar las jornadas (días) de un torneo.
 * Proporciona métodos para mostrar, agregar, actualizar y obtener jornadas.
 */
class DaysController {
    private $model;

    /**
     * Constructor de la clase DaysController.
     * 
     * Inicializa una instancia del modelo DayModel.
     */
    public function __construct() {
        $this->model = new DayModel();
    }

    /**
     * Muestra todas las jornadas para un torneo específico.
     * 
     * @param int $idTorneo El ID del torneo del cual se desean obtener las jornadas.
     * @return array Resultado de la consulta de las jornadas.
     */
    public function showDays($idTorneo) {
        return $this->model->getDays($idTorneo);
    }

    /**
     * Agrega una nueva jornada.
     * 
     * @param string $name Nombre de la jornada.
     * @param string $date Fecha de la jornada.
     * @param int $idTorneo El ID del torneo al que pertenece la jornada.
     * @return mixed Resultado de la operación de agregar la jornada.
     */
    public function addDay($name, $date, $idTorneo) {
        // Intentar agregar la jornada utilizando el modelo
        $resultado = $this->model->addDay($name, $date, $idTorneo);
    
        return $resultado;
    }

    /**
     * Obtiene todos los torneos.
     * 
     * @return array Lista de torneos.
     */
    public function getTournaments() {
        return $this->model->getTournaments();
    }

    /**
     * Obtiene una jornada específica por su ID.
     * 
     * @param int $idJornada El ID de la jornada que se desea obtener.
     * @return mixed Resultado de la consulta de la jornada.
     */
    public function getDayById($idJornada) {
        return $this->model->getDayById($idJornada);
    }    

    /**
     * Actualiza una jornada existente.
     * 
     * @param int $idJornada El ID de la jornada a actualizar.
     * @param string $nombre Nuevo nombre de la jornada.
     * @param string $fecha Nueva fecha de la jornada.
     * @param int $idTorneo El ID del torneo al que pertenece la jornada.
     * @return mixed Resultado de la operación de actualización de la jornada.
     */
    public function updateDay($idJornada, $nombre, $fecha, $idTorneo) {
        return $this->model->updateDay($idJornada, $nombre, $fecha, $idTorneo);
    }

    public function deleteDay($idJornada) {
        
        return $this->model->deleteDay($idJornada);
    }
}

?>
