<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir el modelo de standings
require_once BASE_PATH . 'models/standingModel.php';

/**
 * Clase StandingController
 * 
 * Controlador para gestionar el standing de un torneo.
 * Proporciona métodos para obtener el standing general del torneo.
 */
class StandingController
{
    private $model;

    /**
     * Constructor de la clase StandingController.
     * 
     * Inicializa una instancia del modelo StandingModel.
     * 
     * @param mixed $db Conexión a la base de datos.
     */
    public function __construct($db)
    {
        $this->model = new StandingModel($db);
    }

    /**
     * Obtiene el standing general del torneo.
     * 
     * @param int $idTorneo El ID del torneo.
     * @return array El standing general del torneo.
     * @throws Exception Si el ID del torneo es inválido.
     */
    public function getStandingByTournament($idTorneo)
    {
        // Validar que el ID del torneo sea un número entero positivo
        if (!ctype_digit((string)$idTorneo) || $idTorneo <= 0) {
            throw new Exception("ID del torneo inválido");
        }

        // Llamar al método del modelo para obtener el standing
        return $this->model->getStandingByTournament((int)$idTorneo);
    }
}
?>
