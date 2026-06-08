<?php
// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir el modelo de partidos
require_once BASE_PATH . 'models/matchModel.php';

/**
 * Clase MatchesController
 * 
 * Controlador para gestionar los partidos en un torneo.
 * Proporciona métodos para insertar, obtener y validar partidos.
 */
class MatchesController {
    private $model;

    /**
     * Constructor de la clase MatchesController.
     * 
     * Inicializa una instancia del modelo MatchModel.
     */
    public function __construct() {
        $this->model = new MatchModel();
    }

    /**
     * Inserta un nuevo partido.
     * 
     * @param array $datosPartido Datos del partido a insertar.
     * @return mixed Resultado de la operación de inserción del partido.
     */
    public function insertMatch($datosPartido) {
        // Validar que los equipos sean diferentes
        if ($datosPartido['idEquipoLocal'] === $datosPartido['idEquipoVisitante']) {
            $_SESSION['error'] = 'El equipo local y visitante no pueden ser iguales.';
            return false;
        }
    
        // Validar si los datos obligatorios están presentes
        $requiredFields = ['idTorneo', 'idEquipoLocal', 'idEquipoVisitante', 'fecha', 'hora', 'categoria', 'tipoJuego', 'sede'];
        foreach ($requiredFields as $field) {
            if (!isset($datosPartido[$field]) || empty(trim($datosPartido[$field]))) {
                $_SESSION['error'] = "El campo {$field} es obligatorio.";
                return false;
            }
        }
    
        // Validar si ya existe un partido con los mismos datos
        if ($this->model->matchExists(
            $datosPartido['fecha'],
            $datosPartido['hora'],
            $datosPartido['idEquipoLocal'],
            $datosPartido['idEquipoVisitante']
        )) {
            $_SESSION['error'] = 'Ya existe un partido programado con esos detalles.';
            return false;
        }
    
        // Intentar insertar el partido
        return $this->model->insertMatch($datosPartido);
    }

    /**
     * Obtiene los partidos asociados a un torneo específico.
     * 
     * @param int $idTorneo El ID del torneo del cual se desean obtener los partidos.
     * @return array Resultado de la consulta de partidos.
     */
    public function getMatchesByTournament($idTorneo) {
        return $this->model->getMatchesByTournament($idTorneo);
    }

    /**
     * Obtiene los partidos programados para una fecha específica.
     * 
     * @param string $fecha La fecha para la cual se desean obtener los partidos.
     * @return array Resultado de la consulta de partidos.
     */
    public function getMatchesByDate($fecha) {
        return $this->model->getMatchesByDate($fecha);
    }

    /**
     * Valida si los equipos están en la misma categoría para un torneo específico.
     * 
     * @param int $idEquipoLocal El ID del equipo local.
     * @param int $idEquipoVisitante El ID del equipo visitante.
     * @param int $idTorneo El ID del torneo.
     * @param string $categoria La categoría en la que se encuentran los equipos.
     * @return mixed Resultado de la validación.
     */
    public function validateTeamsInCategory($idEquipoLocal, $idEquipoVisitante, $idTorneo, $categoria) {
        // Llamamos al modelo para realizar la validación
        return $this->model->validateTeamsInCategory($idEquipoLocal, $idEquipoVisitante, $idTorneo, $categoria);
    }

    /**
     * Obtiene los partidos programados para una semana específica.
     * 
     * @param int|null $week La semana para la cual se desean obtener los partidos. Si es null, se usa la semana actual.
     * @param int $idTorneo El ID del torneo.
     * @return array Resultado de la consulta de partidos.
     */
    public function getMatchesByWeek($week, $idTorneo) {
        if ($week === null) {
            $week = date('W'); // Usar la semana actual si no se proporciona
        }
        return $this->model->getMatchesByWeek($week, $idTorneo);
    }

    /**
     * Obtiene los partidos programados para un día específico.
     * 
     * @param int $idJornada El ID de la jornada * @return array Resultado de la consulta de partidos.
     */
    public function getMatchesByDay($idJornada) {
        return $this->model->getMatchesByDay($idJornada);
    }

    /**
     * Obtiene un partido específico por su ID.
     * 
     * @param int $idPartido El ID del partido que se desea obtener.
     * @return mixed Resultado de la consulta del partido.
     */
    public function getMatchById($idPartido) {
        // Llamamos al método del modelo para obtener el partido
        return $this->model->getMatchById($idPartido);
    }

    /**
     * Inserta el marcador de un partido.
     * 
     * @param int $idPartido El ID del partido.
     * @param int $idEquipoLocal El ID del equipo local.
     * @param int $idEquipoVisitante El ID del equipo visitante.
     * @param int $puntosLocal Puntos del equipo local.
     * @param int $puntosVisitante Puntos del equipo visitante.
     * @param bool $esDefault Indica si es un marcador por defecto.
     * @param int $idTorneo El ID del torneo.
     * @return mixed Resultado de la operación de inserción del marcador.
     */
    public function insertarMarcador($idPartido, $idEquipoLocal, $idEquipoVisitante, $puntosLocal, $puntosVisitante, $esDefault, $idTorneo) {
        // Llamar al método del modelo para insertar el marcador
        return $this->model->insertarMarcador($idPartido, $idEquipoLocal, $idEquipoVisitante, $puntosLocal, $puntosVisitante, $esDefault, $idTorneo);
    }
}
?>