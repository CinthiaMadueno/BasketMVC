<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir la configuración de la base de datos
require_once BASE_PATH . 'config/DataBase.php';

/**
 * Clase TeamModel
 * 
 * Modelo para gestionar los equipos en la base de datos.
 * Proporciona métodos para agregar, obtener, actualizar y eliminar equipos,
 * así como para calcular standings y obtener equipos por categoría.
 */
class TeamModel {
    private $PDO;

    /**
     * Constructor de la clase TeamModel.
     * 
     * Inicializa la conexión a la base de datos.
     */
    public function __construct() {
        $conection = new DataBase();
        $this->PDO = $conection->connect();
    }

    /**
     * Método para registrar un nuevo equipo.
     * 
     * @param string $nombre Nombre del equipo.
     * @param string $logotipo URL del logotipo del equipo.
     * @param string $capitan Nombre del capitán del equipo.
     * @param string $email Correo electrónico de contacto del equipo.
     * @param string $telefono Número de teléfono de contacto del equipo.
     * @param int $idGrupo ID del grupo al que pertenece el equipo.
     * @param int $idTorneo ID del torneo al que pertenece el equipo.
     * @return bool Retorna true si se insertó correctamente, false en caso contrario.
     */
    public function addTeam($nombre, $logotipo, $capitan, $email, $telefono, $idGrupo, $idTorneo) {
        $query = "INSERT INTO equipos (nombre, logotipo, capitan, email, telefono, idGrupo, idTorneo) 
                  VALUES (:nombre, :logotipo, :capitan, :email, :telefono,  :idGrupo, :idTorneo)";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':logotipo', $logotipo);
        $stmt->bindParam(':capitan', $capitan);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':idGrupo', $idGrupo);
        $stmt->bindParam(':idTorneo', $idTorneo);
        
        return $stmt->execute(); // Ejecutar la consulta y retornar el resultado
    }

    /**
     * Obtiene una lista de equipos asociados a un torneo específico.
     *
     * @param int $idTorneo El identificador único del torneo.
     * 
     * @return array Un arreglo de asociaciones (arrays) que contiene los datos de los equipos 
     *               asociados al torneo, o un arreglo vacío si no se encuentran resultados.
     *
     * @throws PDOException Si ocurre un error durante la ejecución de la consulta SQL.
     */
    public function getTeamsByTournament($idTorneo) {
        $query = "SELECT * FROM equipos WHERE idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Método para obtener un equipo por su ID.
     * 
     * @param int $id ID del equipo a obtener.
     * @return array|null Detalles del equipo o null si no se encuentra.
     */
    public function getTeamById($id) {
        $query = "SELECT * FROM equipos WHERE idEquipo = :idEquipo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idEquipo', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC); // Debería devolver una sola fila
    }

    /**
     * Método para obtener los jugadores de un equipo.
     * 
     * @param int $teamId ID del equipo del cual se desean obtener los jugadores.
     * @return array Lista de jugadores del equipo.
     */
    public function getPlayersByTeamId($teamId) {
        $query = "SELECT * FROM jugadores WHERE idEquipo = :idEquipo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idEquipo', $teamId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los jugadores del equipo
    }

    /**
     * Método para actualizar un equipo existente.
     * 
     * @param int $idEquipo ID del equipo a actualizar.
     * @param array $data Nuevos datos del equipo.
     * @return bool Retorna true si la actualización fue exitosa, false en caso contrario.
     */
    public function updateTeam($idEquipo, $data) {
        try {
            // Preparar la consulta de actualización
            $query = "UPDATE equipos SET 
                      nombre = :nombre, 
                      capitan = :capitan, 
                      email = :email, 
                      telefono = :telefono,
                      idGrupo = :idGrupo";
    
            // Solo agregar el campo logotipo si está en el arreglo (si hay un archivo nuevo)
            if (!empty($data['logotipo'])) {
                // Agregar el campo logotipo a la consulta
                $query .= ", logotipo = :logotipo";
            }
    
            $query .= " WHERE idEquipo = :idEquipo";
    
            $stmt = $this->PDO->prepare($query);
            
            // Vincular los parámetros
            $stmt->bindParam(':idEquipo', $idEquipo, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $data['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':capitan', $data['capitan'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $data['telefono'], PDO::PARAM_STR);
            $stmt->bindParam(':idGrupo', $data['idGrupo'], PDO::PARAM_INT);
    
            // Si el logotipo está presente, también vincularlo
            if (!empty($data['logotipo'])) {
                $stmt->bindParam(':logotipo', $data['logotipo'], PDO::PARAM_STR);
            }

            // Ejecutar la consulta
            if (!$stmt->execute()) {
                throw new Exception("Error al ejecutar la consulta de actualización.");
            }

            return true; // Retorna true si la actualización fue exitosa
        } catch (Exception $e) {
            // Registrar error o depuración
            error_log("Error al actualizar el equipo: " . $e->getMessage());
            return false; // Retorna false si hubo un error
        }
    }

    /**
     * Método para obtener el logotipo de un equipo por su ID.
     * 
     * @param int $idEquipo ID del equipo.
     * @return string|null URL del logotipo o null si no se encuentra.
     */
    public function getTeamLogo($idEquipo) {
        $query = "SELECT logotipo FROM equipos WHERE idEquipo = :idEquipo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idEquipo', $idEquipo, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['logotipo'] : null; // Retorna el logotipo o null
    }  

    /**
     * Método para eliminar un equipo por su ID.
     * 
     * @param int $idEquipo ID del equipo a eliminar.
     * @return bool Retorna true si se eliminó correctamente, false en caso contrario.
     */
    public function deleteTeam($idEquipo) {
        $query = "DELETE FROM equipos WHERE idEquipo = :idEquipo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idEquipo', $idEquipo, PDO::PARAM_INT);
    
        return $stmt->execute(); // Ejecutar la consulta y retornar el resultado
    }

    /**
     * Método para calcular el standing de los equipos en un torneo.
     * 
     * @param int $idTorneo ID del torneo.
     * @return array Lista de standings calculados.
     */
    public function getCalculatedStanding($idTorneo) {
        $query = "
            SELECT 
            equipos.idEquipo,
            equipos.nombre,

            -- Partidos ganados
            SUM(CASE 
                WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal > juegos.puntosVisitante THEN 1
                WHEN juegos.esDefault = 0 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante > juegos.puntosLocal THEN 1
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal = 20 THEN 1
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante = 20 THEN 1
                ELSE 0
            END) AS partidosGanados,

            -- Partidos perdidos
            SUM(CASE 
                WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal < juegos.puntosVisitante THEN 1
                WHEN juegos.esDefault = 0 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante < juegos.puntosLocal THEN 1
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal = 0 THEN 1
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante = 0 THEN 1
                ELSE 0
            END) AS partidosPerdidos,

            -- Partidos perdidos por default
            SUM(CASE 
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal = 0 THEN 1
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante = 0 THEN 1
                ELSE 0
            END) AS partidosPerdidosDefault,

            -- Puntos a favor
            SUM(CASE 
                WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo THEN juegos.puntosLocal
                WHEN juegos.esDefault = 0 AND partidos.idEquipoVisitante = equipos.idEquipo THEN juegos.puntosVisitante
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo THEN juegos.puntosLocal
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo THEN juegos.puntosVisitante
                ELSE 0
            END) AS puntosFavor,

            -- Puntos en contra
            SUM(CASE 
                WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo THEN juegos.puntosVisitante
                WHEN juegos.esDefault = 0 AND partidos.idEquipoVisitante = equipos.idEquipo THEN juegos.puntosLocal
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo THEN juegos.puntosVisitante
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo THEN juegos.puntosLocal
                ELSE 0
            END) AS puntosContra,

            -- Diferencia de puntos
            SUM(CASE 
                WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo THEN juegos.puntosLocal - juegos.puntosVisitante
                WHEN juegos.esDefault = 0 AND partidos.idEquipoVisitante = equipos.idEquipo THEN juegos.puntosVisitante - juegos.puntosLocal
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo THEN juegos.puntosLocal - juegos.puntosVisitante
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo THEN juegos.puntosVisitante - juegos.puntosLocal
                ELSE 0
            END) AS diferenciaPuntos,

            -- Puntaje
            SUM(CASE 
                -- Victoria por juego regular
                WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal > juegos.puntosVisitante THEN 2
                WHEN juegos.esDefault = 0 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante > juegos.puntosLocal THEN 2
                -- Victoria por default
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal = 20 THEN 2
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante = 20 THEN 2
                -- Derrota jugando
                WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal < juegos.puntosVisitante THEN 1
                WHEN juegos.esDefault = 0 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante < juegos.puntosLocal THEN 1
                -- Derrota por default
                WHEN juegos.esDefault = 1 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal = 0 THEN 0
                WHEN juegos.esDefault = 1 AND partidos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante = 0 THEN 0
                ELSE 0
            END) AS puntaje

        FROM equipos
        LEFT JOIN partidos ON (equipos.idEquipo = partidos.idEquipoLocal OR equipos.idEquipo = partidos.idEquipoVisitante)
        LEFT JOIN juegos ON partidos.idPartido = juegos.idPartido
        WHERE equipos.idTorneo = :idTorneo
        GROUP BY equipos.idEquipo
        ORDER BY puntaje DESC, diferenciaPuntos DESC";

        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los standings calculados
    }

    /**
     * Obtiene los equipos por categoría y torneo
     *
     * @param int $idTorneo El ID del torneo
     * @param string $categoria El nombre de la categoría
     * @return array Lista de equipos correspondientes a la categoría y torneo
     */
    public function getTeamsByCategoryAndTournament($idTorneo, $categoria) {
        // Consulta SQL para obtener los equipos de la categoría y torneo específicos
        $sql = "
            SELECT e.idEquipo, e.nombre
            FROM equipos e
            JOIN grupos g ON e.idGrupo = g.idGrupo
            WHERE e.idTorneo = :idTorneo
              AND g.categoria = :categoria
        ";
    
        try {
            // Preparamos la consulta
            $stmt = $this->PDO->prepare($sql);
            $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
            $stmt->bindParam(':categoria', $categoria, PDO::PARAM_STR);
    
            // Ejecutamos la consulta
            $stmt->execute();
    
            // Obtenemos los resultados
            $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
            // Retornamos los resultados
            return $teams;
    
        } catch (PDOException $e) {
            // Si ocurre un error, lo capturamos y retornamos un mensaje de error
            return ['error' => 'Error al obtener los equipos: ' . $e->getMessage()];
        }
    }
    
    /**
     * Método para calcular el standing de los equipos por categoría en un torneo.
     * 
     * @param int $idTorneo ID del torneo.
     * @param string $category Nombre de la categoría.
     * @return array Lista de standings calculados por categoría.
     */
    public function getCalculatedStandingByCategory($idTorneo, $category) {
        $query = "
            SELECT 
                equipos.idEquipo,
                equipos.nombre,
                COALESCE(SUM(CASE 
                    WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal > juegos.puntosVisitante THEN 1
                    ELSE 0
                END), 0) AS partidosGanados,
                COALESCE(SUM(CASE 
                    WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal < juegos.puntosVisitante THEN 1
                    ELSE 0
                END), 0) AS partidosPerdidos,
                COALESCE(SUM(CASE 
                    WHEN juegos.esDefault = 1 THEN 1
                    ELSE 0
                END), 0) AS partidosPerdidosDefault,
                COALESCE(SUM(juegos.puntosLocal), 0) AS puntosFavor,
                COALESCE(SUM(juegos.puntosVisitante), 0) AS puntosContra,
                (COALESCE(SUM(juegos.puntosLocal), 0) - COALESCE(SUM(juegos.puntosVisitante), 0)) AS diferenciaPuntos,
                (3 * COALESCE(SUM(CASE 
                    WHEN juegos.esDefault = 0 AND partidos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal > juegos.puntosVisitante THEN 1
                    ELSE 0
                END), 0)) AS puntaje,
                -- Calcular la cantidad de partidos jugados
                COALESCE(SUM(CASE 
                    WHEN partidos.idEquipoLocal = equipos.idEquipo THEN 1
                    WHEN partidos.idEquipoVisitante = equipos.idEquipo THEN 1
                    ELSE 0
                END), 0) AS partidosJugados
            FROM equipos
            LEFT JOIN partidos ON (equipos.idEquipo = partidos.idEquipoLocal OR equipos.idEquipo = partidos.idEquipoVisitante)
            LEFT JOIN juegos ON partidos.idPartido = juegos.idPartido
            INNER JOIN grupos ON equipos.idGrupo = grupos.idGrupo
            WHERE equipos.idTorneo = :idTorneo AND grupos.categoria = :categoria
            GROUP BY equipos.idEquipo
            ORDER BY partidosJugados DESC, puntaje DESC, equipos.nombre ASC";
        
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->bindParam(':categoria', $category, PDO::PARAM_STR);
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los standings calculados por categoría
    }
}
?>
