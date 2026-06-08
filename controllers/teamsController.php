<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir el modelo de equipos
require_once BASE_PATH . 'models/teamModel.php';

/**
 * Clase TeamsController
 * 
 * Controlador para gestionar los equipos en un torneo.
 * Proporciona métodos para agregar, obtener, actualizar y eliminar equipos.
 */
class TeamsController {
    private $model;

    /**
     * Constructor de la clase TeamsController.
     * 
     * Inicializa una instancia del modelo TeamModel.
     */
    public function __construct() {
        // Inicializa el modelo
        $this->model = new TeamModel();
    }

    /**
     * Registra un nuevo equipo.
     * 
     * @param array $data Datos del equipo a registrar.
     * @param int $idTorneo El ID del torneo al que pertenece el equipo.
     * @return mixed Resultado de la operación de registro del equipo.
     */
    public function addTeam($data, $idTorneo) {
        return $this->model->addTeam($data['nombre'], $data['logotipo'], $data['capitan'], $data['email'], $data['telefono'], $data['idGrupo'], $idTorneo);
    }

    /**
     * Obtiene los equipos asociados a un torneo específico.
     *
     * Esta función utiliza el modelo para recuperar los equipos vinculados al
     * identificador del torneo proporcionado.
     *
     * @param int $idTorneo El identificador único del torneo.
     * @return array Lista de equipos asociados al torneo.
     */
    public function getTeamsByTournament($idTorneo) {
        return $this->model->getTeamsByTournament($idTorneo);
    }

    /**
     * Obtiene un equipo por su ID.
     * 
     * @param int $id El ID del equipo que se desea obtener.
     * @return mixed Resultado de la consulta del equipo.
     */
    public function getTeamById($id) {
        return $this->model->getTeamById($id);
    }

    /**
     * Obtiene los jugadores de un equipo específico.
     * 
     * @param int $teamId El ID del equipo del cual se desean obtener los jugadores.
     * @return array Lista de jugadores del equipo.
     */
    public function getTeamPlayers($teamId) {
        // Obtiene los jugadores de un equipo específico
        return $this->model->getPlayersByTeamId($teamId);
    }
    
    /**
     * Edita un equipo existente.
     * 
     * @param int $id El ID del equipo a editar.
     * @param array $data Nuevos datos del equipo.
     * @return mixed Resultado de la operación de actualización del equipo.
     */
    public function updateTeam($id, $data) {
        return $this->model->updateTeam($id, $data);
    }

    /**
     * Obtiene el logotipo de un equipo.
     * 
     * @param int $id El ID del equipo del cual se desea obtener el logotipo.
     * @return mixed El logotipo del equipo.
     */
    public function getTeamLogo($id) {
        $logo = $this->model->getTeamLogo($id);
        return $logo;
    }


    /**
     * Elimina un equipo específico.
     * 
     * @param int $idEquipo El ID del equipo a eliminar.
     * @param int $idTorneo El ID del torneo al que pertenece el equipo.
     */
    public function deleteTeam($idEquipo, $idTorneo) {
        // Llamar al método del modelo para eliminar el equipo de la base de datos
        if ($this->model->deleteTeam($idEquipo)) {
            $_SESSION['success'] = "Equipo eliminado con éxito.";
        } else {
            $_SESSION['error'] = "Error al eliminar el Equipo.";
        }

        // Redirigir a la página de equipos del torneo correspondiente
        header('Location: ../organizerViews/teams.php?idTorneo=' . htmlspecialchars($idTorneo));
        exit();
    }

    /**
     * Obtiene el standing general del torneo.
     * 
     * @param int $idTorneo El ID del torneo.
     * @return array El standing general del torneo.
     * @throws Exception Si el ID del torneo es inválido.
     */
    public function getCalculatedStanding($idTorneo) {
        if (!ctype_digit((string)$idTorneo) || $idTorneo <= 0) {
            throw new Exception("ID del torneo inválido");
        }

        return $this->model->getCalculatedStanding($idTorneo);
    }

    /**
     * Obtiene los equipos por categoría y torneo.
     * 
     * @param int $idTorneo El ID del torneo.
     * @param string $category La categoría de los equipos.
     * @return array Lista de equipos en la categoría y torneo especificados.
     */
    public function getTeamsByCategoryAndTournament($idTorneo, $category) {
        return $this-> model->getTeamsByCategoryAndTournament($idTorneo, $category);
    }
    
    /**
     * Obtiene el standing calculado por categoría.
     * 
     * @param int $idTorneo El ID del torneo.
     * @param string $category La categoría para la cual se desea obtener el standing.
     * @return array El standing calculado por categoría.
     */
    public function getCalculatedStandingByCategory($idTorneo, $category) {
        return $this->model->getCalculatedStandingByCategory($idTorneo, $category);
    }
}

?>