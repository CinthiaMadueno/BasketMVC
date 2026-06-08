<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir el modelo de jugadores
require_once BASE_PATH . 'models/playerModel.php';

/**
 * Clase PlayersController
 * 
 * Controlador para gestionar los jugadores en un torneo.
 * Proporciona métodos para insertar jugadores, guardar estadísticas y obtener resultados.
 */
class PlayersController {

    /**
     * Constructor de la clase PlayersController.
     * 
     * Inicializa una instancia del modelo PlayerModel.
     */
    public function __construct() {
        $this->model = new PlayerModel();
    }

    /**
     * Inserta un nuevo jugador.
     * 
     * @param array $datosJugador Datos del jugador a insertar.
     * @return mixed Resultado de la operación de inserción del jugador.
     */
    public function insertPlayer($datosJugador) {
        return $this->model->insertPlayer($datosJugador);
    }

    /**
     * Guarda las estadísticas de un jugador.
     * 
     * @param array $data Datos de las estadísticas del jugador.
     */
    public function savePlayerStats($data) {
        $playerModel = new PlayerModel();

        // Insertar los datos en la base de datos
        $result = $playerModel->insertPlayerStats($data['puntos'], $data['faltas'], $data['tirosTres']);

        // Redirigir según el resultado de la inserción
        if ($result) {
            header('Location: players.php?status=success');
        } else {
            header('Location: players.php?status=error');
        }
    }

    /**
     * Obtiene los jugadores de un equipo específico.
     * 
     * @param int $idEquipo El ID del equipo del cual se desean obtener los jugadores.
     * @return array Resultado de la consulta de jugadores.
     */
    public function getPlayersByTeam($idEquipo) {
        return $this->model->getPlayersByTeam($idEquipo);
    }

    /**
     * Obtiene los resultados de un jugador específico.
     * 
     * @param int $idJugador El ID del jugador del cual se desean obtener los resultados.
     * @return mixed Resultado de la consulta de resultados del jugador.
     */
    public function getPlayerResults($idJugador) {
        return $this->model->getPlayerResults($idJugador);
    }

    /**
     * Inserta el puntaje de un jugador en un partido.
     * 
     * @param int $idPartido El ID del partido.
     * @param int $idJugador El ID del jugador.
     * @param int $puntos Puntos anotados por el jugador.
     * @param int $faltas Faltas cometidas por el jugador.
     * @param int $tirosTres Tiros de tres puntos realizados por el jugador.
     * @return mixed Resultado de la operación de inserción del puntaje.
     */
    public function insertPlayerScore($idPartido, $idJugador, $puntos, $faltas, $tirosTres) {
        return $this->model->insertPlayerScore($idPartido, $idJugador, $puntos, $faltas, $tirosTres);
    }

    /**
     * Obtiene todos los jugadores.
     * 
     * @return array Lista de todos los jugadores.
     */
    public function getAllPlayersByUser($usuarioOrganizador) {

        return $this->model->getAllPlayersByUser($usuarioOrganizador);
    }
}
?>