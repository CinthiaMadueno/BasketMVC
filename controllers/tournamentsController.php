<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir el modelo de torneos
require_once BASE_PATH . 'models/tournamentModel.php';

/**
 * Clase TournamentsController
 * 
 * Controlador para gestionar los torneos.
 * Proporciona métodos para agregar, mostrar, editar y eliminar torneos.
 */
class TournamentsController {
    private $model;

    /**
     * Constructor de la clase TournamentsController.
     * 
     * Inicializa una instancia del modelo TournamentModel.
     */
    public function __construct() {
        $this->model = new TournamentModel();
    }

    /**
     * Método para agregar un nuevo torneo.
     * 
     * @param array $data Datos del torneo a agregar.
     * @return mixed Resultado de la operación de inserción del torneo.
     */
    public function addTournament($data) {
        // Llamar a la función del modelo para insertar el torneo
        return $this->model->addTournament(
            $data['nombre'], 
            $data['logoTorneo'], 
            $data['patrocinadores'], 
            $data['logosPatrocinadores'], 
            $data['organizador'],
            $data['sede'], 
            $data['premio1'], 
            $data['premio2'], 
            $data['premio3'], 
            $data['otroPremio'], 
            $data['usuarioOrganizador'], 
            $data['contraseñaOrganizador']
        );
    }
    
    /**
     * Método para mostrar todos los torneos.
     * 
     * @return array Lista de torneos.
     */
    public function showTournaments() {
        // Obtener los torneos del modelo
        return $this->model->getTournaments();
    }    

    /**
     * Método para mostrar un torneo específico.
     * 
     * @param int $idTorneo El ID del torneo que se desea obtener.
     * @return mixed Resultado de la consulta del torneo.
     */
    public function getTournamentById($idTorneo) {
        // Usamos el modelo para obtener los datos del torneo por ID
        return $this->model->getTournamentById($idTorneo);
    }
    
    /**
     * Método para mostrar torneos por usuario.
     * 
     * @param string $usuario El nombre de usuario para filtrar los torneos.
     * @return array Lista de torneos asociados al usuario.
     */
    public function showTournamentsByUser ($usuario) {
        // Obtener torneos por usuario
        $tournaments = $this->model->getTournamentsByUser ($usuario);
    
        // Retornar un array vacío si no se encuentran torneos
        return $tournaments ?: [];
    }
    
    /**
     * Método para obtener el logotipo de un torneo.
     * 
     * @param int $id El ID del torneo del cual se desea obtener el logotipo.
     * @return mixed El logotipo del torneo.
     */
    public function getTournamentLogo($id) {
        $logo = $this->model->getTournamentLogo($id);
        return $logo;
    }

    /**
     * Método para obtener los logotipos de los patrocinadores de un torneo.
     * 
     * @param int $id El ID del torneo del cual se desean obtener los logotipos de los patrocinadores.
     * @return mixed Lista de logotipos de patrocinadores.
     */
    public function getTournamentSponsorLogos($id) {
        $logos = $this->model->getTournamentSponsorLogos($id);
        return $logos;
    }

    /**
     * Método para editar un torneo existente.
     * 
     * @param int $id El ID del torneo a editar.
     * @param array $datos Nuevos datos del torneo.
     * @return mixed Resultado de la operación de actualización del torneo.
     */
    public function updateTournament($id, $datos) {
        // Verificar que el ID del torneo esté presente en los parámetros
        if (empty($id)) {
            $_SESSION['error'] = "El ID del torneo no está presente.";
            header('Location: editTournament.php?id=' . $id);
            exit();
        }
        return $this->model->updateTournament($id, $datos);
    }

    /**
     * Método para eliminar un torneo.
     * 
     * @param int $idTorneo El ID del torneo a eliminar.
     */
    public function deleteTournament($idTorneo) {
        // Llamar al método del modelo para eliminar el torneo de la base de datos
        if ($this->model->deleteTournament($idTorneo)) {
            $_SESSION['success'] = "Torneo eliminado con éxito.";
        } else {
            $_SESSION['error'] = "Error al eliminar el torneo.";
        }
    
        header('Location: tournaments.php');
        exit();
    }

    /**
     * Método para obtener estadísticas generales de enfrentamientos por torneo.
     * 
     * @param int $idTorneo El ID del torneo para el cual se desean obtener las estadísticas.
     * @return mixed Resultado de la consulta de estadísticas del torneo.
     */
    public function getTournamentStandings($idTorneo) {
        return $this->model->getTournamentStandings($idTorneo);
    }
}

?>