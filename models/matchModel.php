<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir la configuración de la base de datos
require_once BASE_PATH . 'config/DataBase.php';

/**
 * Clase MatchModel
 * 
 * Modelo para gestionar los partidos en un torneo.
 * Proporciona métodos para insertar, obtener y validar partidos.
 */
class MatchModel {
    private $PDO;

    /**
     * Constructor de la clase MatchModel.
     * 
     * Inicializa la conexión a la base de datos.
     */
    public function __construct() {
        $conection = new DataBase();
        $this->PDO = $conection->connect();
    }

    /**
     * Método para insertar un nuevo partido.
     * 
     * @param array $datosPartido Datos del partido a insertar.
     * @return bool Retorna true si la inserción fue exitosa, false en caso contrario.
     */
    public function insertMatch($datosPartido) {
        $sql = "INSERT INTO partidos (idTorneo, idEquipoLocal, idEquipoVisitante, fecha, hora, categoria, tipoJuego, sede, idJornada) 
                VALUES (:idTorneo, :idEquipoLocal, :idEquipoVisitante, :fecha, :hora, :categoria, :tipoJuego, :sede, :idJornada)";
        $stmt = $this->PDO->prepare($sql);
    
        // Vincular parámetros
        $stmt->bindParam(':idTorneo', $datosPartido['idTorneo']);
        $stmt->bindParam(':idEquipoLocal', $datosPartido['idEquipoLocal']);
        $stmt->bindParam(':idEquipoVisitante', $datosPartido['idEquipoVisitante']);
        $stmt->bindParam(':fecha', $datosPartido['fecha']);
        $stmt->bindParam(':hora', $datosPartido['hora']);
        $stmt->bindParam(':categoria', $datosPartido['categoria']);
        $stmt->bindParam(':tipoJuego', $datosPartido['tipoJuego']);
        $stmt->bindParam(':sede', $datosPartido['sede']);
        $stmt->bindParam(':idJornada', $datosPartido['idJornada']); // Vincular idJornada
    
        return $stmt->execute(); // Retorna el resultado de la ejecución
    }
    
    /**
     * Método privado para actualizar la cantidad de enfrentamientos entre equipos.
     * 
     * @param int $idEquipoLocal ID del equipo local.
     * @param int $idEquipoVisitante ID del equipo visitante.
     */
    private function updateMatchCount($idEquipoLocal, $idEquipoVisitante) {
        $sql = "INSERT INTO enfrentamientos (idEquipo1, idEquipo2, cantidad)
                VALUES (:idEquipoLocal, :idEquipoVisitante, 1)
                ON DUPLICATE KEY UPDATE cantidad = cantidad + 1";
        $stmt = $this->PDO->prepare($sql);

        // Vincular parámetros
        $stmt->bindParam(':idEquipoLocal', $idEquipoLocal);
        $stmt->bindParam(':idEquipoVisitante', $idEquipoVisitante);

        $stmt->execute(); // Ejecutar la consulta
    }

    /**
     * Método para verificar si un partido ya existe.
     * 
     * @param string $fecha Fecha del partido.
     * @param string $hora Hora del partido.
     * @param int $idEquipoLocal ID del equipo local.
     * @param int $idEquipoVisitante ID del equipo visitante.
     * @return bool Retorna true si el partido ya existe, false en caso contrario.
     */
    public function matchExists($fecha, $hora, $idEquipoLocal, $idEquipoVisitante) {
        $sql = "SELECT COUNT(*) as total 
                FROM partidos 
                WHERE fecha = :fecha 
                  AND hora = :hora 
                  AND idEquipoLocal = :idEquipoLocal 
                  AND idEquipoVisitante = :idEquipoVisitante";
        $stmt = $this->PDO->prepare($sql);
    
        // Vincular parámetros
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':hora', $hora);
        $stmt->bindParam(':idEquipoLocal', $idEquipoLocal);
        $stmt->bindParam(':idEquipoVisitante', $idEquipoVisitante);
    
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
        return $result['total'] > 0; // Retorna true si el total es mayor que  cero
    }

    /**
     * Método para obtener los partidos por torneo.
     * 
     * @param int $idTorneo ID del torneo del cual se desean obtener los partidos.
     * @return array Lista de partidos asociados al torneo.
     */
    public function getMatchesByTournament($idTorneo) {
        $sql = "
            SELECT 
                p.*, 
                j.nombre AS nombreJornada, 
                el.nombre AS equipoLocal, 
                ev.nombre AS equipoVisitante
            FROM 
                partidos p
            INNER JOIN 
                jornadas j 
            ON 
                p.idJornada = j.idJornada
            INNER JOIN 
                equipos el 
            ON 
                p.idEquipoLocal = el.idEquipo
            INNER JOIN 
                equipos ev 
            ON 
                p.idEquipoVisitante = ev.idEquipo
            WHERE 
                p.idTorneo = :idTorneo
            ORDER BY 
                j.fecha, p.hora
        ";
    
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los partidos encontrados
    }
     
    /**
     * Método para obtener los partidos por fecha.
     * 
     * @param string $fecha Fecha para filtrar los partidos.
     * @return array Lista de partidos en la fecha especificada.
     */
    public function getMatchesByDate($fecha) {
        $sql = "SELECT * FROM partidos WHERE fecha = :fecha";
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna los partidos encontrados
    }

    /**
     * Método para validar que los equipos están en la misma categoría.
     * 
     * @param int $idEquipoLocal ID del equipo local.
     * @param int $idEquipoVisitante ID del equipo visitante.
     * @param int $idTorneo ID del torneo.
     * @param string $categoria Categoría a validar.
     * @return bool Retorna true si ambos equipos están en la misma categoría, false en caso contrario.
     */
    public function validateTeamsInCategory($idEquipoLocal, $idEquipoVisitante, $idTorneo, $categoria) {
        $sql = "
            SELECT COUNT(*) as total
            FROM equipos e
            INNER JOIN grupos g ON e.idGrupo = g.idGrupo
            WHERE e.idEquipo IN (:idEquipoLocal, :idEquipoVisitante)
            AND g.categoria = :categoria
            AND g.idTorneo = :idTorneo
        ";
    
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindParam(':idEquipoLocal', $idEquipoLocal, PDO::PARAM_INT);
        $stmt->bindParam(':idEquipoVisitante', $idEquipoVisitante, PDO::PARAM_INT);
        $stmt->bindParam(':categoria', $categoria, PDO::PARAM_STR);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
    
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] == 2; // Ambos equipos deben coincidir con la categoría
    }

    /**
     * Método para obtener los partidos por semana.
     * 
     * @param int $week Número de la semana.
     * @param int $idTorneo ID del torneo.
     * @return array Lista de partidos en la semana especificada.
     */
    public function getMatchesByWeek($week, $idTorneo) {
        try {
            $query = "SELECT fecha, idEquipoLocal, idEquipoVisitante, hora, sede 
                      FROM partidos 
                      WHERE WEEK(fecha, 1) = :week 
                      AND idTorneo = :idTorneo 
                      ORDER BY fecha ASC";
            $stmt = $this->PDO->prepare($query);
            $stmt->bindParam(':week', $week, PDO::PARAM_INT);
            $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna los partidos encontrados
        } catch (PDOException $e) {
            error_log('Error fetching matches: ' . $e->getMessage());
            return []; // Retorna un array vacío en caso de error
        }
    }    
    
    /**
     * Método para obtener los partidos por jornada.
     * 
     * @param int $idJornada ID de la jornada para filtrar los partidos.
     * @return array Lista de partidos en la jornada especificada.
     */
    public function getMatchesByDay($idJornada) {
        $query = "SELECT 
                    partidos.idPartido, 
                    partidos.idEquipoLocal, 
                    partidos.idEquipoVisitante,
                    partidos.fecha, 
                    partidos.hora,
                    partidos.sede
                  FROM partidos
                  WHERE partidos.idJornada = :idJornada"; 
    
        $stmt = $this->PDO->prepare($query);
    
        if (!$stmt) {
            die("Error en la preparación de la consulta: " . $this->PDO->errorInfo());
        }
    
        $stmt->bindParam(':idJornada', $idJornada, PDO::PARAM_INT);
    
        $stmt->execute();
    
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        if ($result && count($result) > 0) {
            return $result; // Devuelve los partidos encontrados
        } else {
            return []; // Devuelve un array vacío si no hay resultados
        }
    }
    
    /**
     * Método para obtener un partido por su ID.
     * 
     * @param int $idPartido ID del partido a obtener.
     * @return array|null Detalles del partido o null si no se encuentra.
     */
    public function getMatchById($idPartido) {
        $query = "SELECT * FROM partidos WHERE idPartido = :idPartido";
        $stmt = $this->PDO->prepare($query);
        
        $stmt->bindParam(':idPartido', $idPartido, PDO::PARAM_INT);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC); // Retorna los datos del partido
        } else {
            return null; // Si no se encuentra el partido
        }
    }

    /**
     * Método para insertar el marcador de un partido.
     * 
     * @param int $idPartido ID del partido.
     * @param int $idEquipoLocal ID del equipo local.
     * @param int $idEquipoVisitante ID del equipo visitante.
     * @param int $puntosLocal Puntos del equipo local.
     * @param int $puntosVisitante Puntos del equipo visitante.
     * @param int $esDefault Indica si es un marcador por defecto.
     * @param int $idTorneo ID del torneo.
     * @return bool Retorna true si la inserción fue exitosa, false en caso contrario.
     */
    public function insertarMarcador($idPartido, $idEquipoLocal, $idEquipoVisitante, $puntosLocal, $puntosVisitante, $esDefault, $idTorneo) {
        $sql = "
        INSERT INTO juegos (puntosLocal, puntosVisitante, esDefault, idPartido, idEquipoLocal, idTorneo, idEquipoVisitante) 
        VALUES (:puntosLocal, :puntosVisitante, :esDefault, :idPartido, :idEquipoLocal, :idTorneo, :idEquipoVisitante)
        ON DUPLICATE KEY UPDATE 
            puntosLocal = :puntosLocal, 
            puntosVisitante = :puntosVisitante, 
            esDefault = :esDefault";

        $stmt = $this->PDO->prepare($sql);

        // Vincular los parámetros
        $stmt->bindParam(':idPartido', $idPartido, PDO::PARAM_INT);
        $stmt->bindParam(':idEquipoLocal', $idEquipoLocal, PDO::PARAM_INT);
        $stmt->bindParam(':idEquipoVisitante', $idEquipoVisitante, PDO::PARAM_INT);
        $stmt->bindParam(':puntosLocal', $puntosLocal, PDO::PARAM_INT);
        $stmt->bindParam(':puntosVisitante', $puntosVisitante, PDO::PARAM_INT);
        $stmt->bindParam(':esDefault', $esDefault, PDO::PARAM_INT);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);

        return $stmt->execute(); // Ejecutar la consulta y devolver el resultado
    }
}
?>