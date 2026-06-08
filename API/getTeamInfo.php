<?php
// Configuración para mostrar errores (opcional, útil en desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Requerir la configuración de la base de datos
require_once('../config/DataBase.php');

/**
 * Clase API para manejar las operaciones relacionadas con torneos y equipos.
 */
class API {
    private $PDO;

    /**
     * Constructor de la clase API.
     * Establece la conexión a la base de datos.
     */
    public function __construct() {
        $connection = new DataBase();
        $this->PDO = $connection->connect();
    }

    /**
     * Obtener equipos por ID de torneo.
     */
    public function getTeamsByTournament($idTorneo) {
        $query = "SELECT 
                    equipos.idEquipo,
                    equipos.nombre AS nombreEquipo,
                    equipos.capitan,
                    equipos.email,
                    equipos.telefono,
                    nombreGrupo
                  FROM equipos
                  LEFT JOIN grupos ON equipos.idGrupo = grupos.idGrupo
                  WHERE equipos.idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener un equipo por su ID.
     */
    public function getTeamById($idEquipo) {
        $query = "SELECT nombre, logotipo, idGrupo, capitan, email, telefono 
                  FROM equipos 
                  WHERE idEquipo = :idEquipo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idEquipo', $idEquipo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener grupos por ID de torneo.
     */
    public function getGroupsByTournament($idTorneo) {
        $query = "SELECT * FROM grupos WHERE idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Crear instancia de la clase API
$api = new API();

// Configurar encabezados para la respuesta
header('Content-Type: application/json');

// Obtener el método de solicitud y parámetros
$requestMethod = $_SERVER['REQUEST_METHOD'];

if ($requestMethod === 'GET') {
    // Manejo de solicitudes GET
    try {
        if (isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo'])) {
            // Obtener equipos por torneo
            $idTorneo = intval($_GET['idTorneo']);
            $teams = $api->getTeamsByTournament($idTorneo);

            if (!empty($teams)) {
                echo json_encode($teams);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'No se encontraron equipos para el torneo especificado.']);
            }
        } elseif (isset($_GET['idEquipo']) && ctype_digit($_GET['idEquipo'])) {
            // Obtener un equipo por su ID
            $idEquipo = intval($_GET['idEquipo']);
            $team = $api->getTeamById($idEquipo);

            if (!empty($team)) {
                echo json_encode($team);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'No se encontró el equipo especificado.']);
            }
        } elseif (isset($_GET['idTorneoGroups']) && ctype_digit($_GET['idTorneoGroups'])) {
            // Obtener grupos por torneo
            $idTorneoGroups = intval($_GET['idTorneoGroups']);
            $groups = $api->getGroupsByTournament($idTorneoGroups);

            if (!empty($groups)) {
                echo json_encode($groups);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'No se encontraron grupos para el torneo especificado.']);
            }
        } else {
            // Respuesta para parámetros inválidos
            http_response_code(400);
            echo json_encode(['message' => 'Parámetros inválidos o faltantes.']);
        }
    } catch (PDOException $e) {
        // Manejo de errores de la base de datos
        http_response_code(500);
        echo json_encode(['error' => 'Error al consultar la base de datos.', 'details' => $e->getMessage()]);
    }
} else {
    // Respuesta para métodos no permitidos
    http_response_code(405);
    echo json_encode(['message' => 'Método no permitido.']);
}
