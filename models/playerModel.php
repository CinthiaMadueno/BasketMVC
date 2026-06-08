<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir la configuración de la base de datos
require_once BASE_PATH . 'config/DataBase.php';

/**
 * Clase PlayerModel
 * 
 * Modelo para gestionar los jugadores en la base de datos.
 * Proporciona métodos para insertar, obtener y actualizar jugadores y sus estadísticas.
 */
class PlayerModel {
    private $PDO;

    /**
     * Constructor de la clase PlayerModel.
     * 
     * Inicializa la conexión a la base de datos.
     */
    public function __construct() {
        $conection = new DataBase();
        $this->PDO = $conection->connect();
    }

    /**
     * Método para insertar un jugador en la base de datos.
     * 
     * @param array $datosJugador Datos del jugador a insertar.
     * @return bool Retorna true si se insertó correctamente, false en caso de error.
     */
    public function insertPlayer($datosJugador) {
        try {
            // Preparar la consulta SQL
            $query = "INSERT INTO jugadores (idEquipo, nombre, apellidos, fechaNacimiento, correo, telefono, tipoSangre, contactoEmergencia, foto) 
                      VALUES (:idEquipo, :nombre, :apellidos, :fechaNacimiento, :correo, :telefono, :tipoSangre, :contactoEmergencia, :foto)";
            
            // Preparar la declaración
            $stmt = $this->PDO->prepare($query);
            
            // Asignar los parámetros a la declaración SQL
            $stmt->bindParam(':idEquipo', $datosJugador['idEquipo'], PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $datosJugador['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':apellidos', $datosJugador['apellidos'], PDO::PARAM_STR);
            $stmt->bindParam(':fechaNacimiento', $datosJugador['fechaNacimiento'], PDO::PARAM_STR);
            $stmt->bindParam(':correo', $datosJugador['correo'], PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $datosJugador['telefono'], PDO::PARAM_STR);
            $stmt->bindParam(':tipoSangre', $datosJugador['tipoSangre'], PDO::PARAM_STR);
            $stmt->bindParam(':contactoEmergencia', $datosJugador['contactoEmergencia'], PDO::PARAM_STR);
            $stmt->bindParam(':foto', $datosJugador['foto'], PDO::PARAM_STR);

            // Ejecutar la declaración
            if ($stmt->execute()) {
                return true; // Si se insertó correctamente
            } else {
                return false; // Si hubo un error
            }
        } catch (PDOException $e) {
            // En caso de error
            return false;
        }
    }

    /**
     * Método para insertar estadísticas de un jugador.
     * 
     * @param string $nombre Nombre del jugador.
     * @param int $puntos Puntos anotados por el jugador.
     * @param int $faltas Faltas cometidas por el jugador.
     * @param int $tirosTres Tiros de tres puntos realizados por el jugador.
     * @return bool Retorna true si la inserción fue exitosa, false en caso contrario.
     */
    public function insertPlayerStats($nombre, $puntos, $faltas, $tirosTres) {
        $query = $this->PDO->prepare("INSERT INTO jugadores (puntos_totales, faltas, tirosTres) VALUES (?, ?, ?)");
        return $query->execute([$nombre, $puntos, $faltas, $tirosTres]);
    }

    /**
     * Método para obtener los jugadores de un equipo específico.
     * 
     * @param int $idEquipo ID del equipo del cual se desean obtener los jugadores.
     * @return array Lista de jugadores del equipo.
     */
    public function getPlayersByTeam($idEquipo) {
        $query = "SELECT p.idJugador, p.nombre, p.apellidos, p.fechaNacimiento, p.correo, p.telefono, p.tipoSangre, p.contactoEmergencia, p.foto
                  FROM jugadores p
                  WHERE p.idEquipo = :idEquipo";  // Filtrado por el idEquipo
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idEquipo', $idEquipo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los jugadores ```php
    }

    /**
     * Método para obtener los resultados de un jugador específico.
     * 
     * @param int $idJugador ID del jugador del cual se desean obtener los resultados.
     * @return array Arreglo con las sumas totales de puntos, faltas y tiros de tres.
     */
    public function getPlayerResults($idJugador) {
        // Consulta para obtener las sumas totales de puntos, faltas y tiros de tres para el jugador
        $query = "SELECT 
                      SUM(puntos) AS totalPuntos, 
                      SUM(faltas) AS totalFaltas, 
                      SUM(tirosTres) AS totalTirosTres
                  FROM estadisticas_jugadores 
                  WHERE idJugador = :idJugador"; // Filtrado por idJugador
        
        // Preparar la consulta
        $stmt = $this->PDO->prepare($query);
        
        // Vincular el parámetro idJugador
        $stmt->bindParam(':idJugador', $idJugador, PDO::PARAM_INT);
        
        // Ejecutar la consulta
        $stmt->execute();
        
        // Obtener el resultado como un array asociativo
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
        // Si no se obtiene un resultado, devolver null o valores predeterminados
        return $result ? $result : [
            'totalPuntos' => 0,
            'totalFaltas' => 0,
            'totalTirosTres' => 0,
        ];
    }

    /**
     * Método para insertar el puntaje de un jugador en un partido.
     * 
     * @param int $idPartido ID del partido.
     * @param int $idJugador ID del jugador.
     * @param int $puntos Puntos anotados por el jugador en el partido.
     * @param int $faltas Faltas cometidas por el jugador en el partido.
     * @param int $tirosTres Tiros de tres puntos realizados por el jugador en el partido.
     * @return bool Retorna true si la inserción fue exitosa, false en caso contrario.
     */
    public function insertPlayerScore($idPartido, $idJugador, $puntos, $faltas, $tirosTres) {
        try {
            // La consulta SQL ajustada para la nueva estructura
            $sql = "
                INSERT INTO estadisticas_jugadores (idPartido, idJugador, puntos, faltas, tirosTres) 
                VALUES (:idPartido, :idJugador, :puntos, :faltas, :tirosTres)
                ON DUPLICATE KEY UPDATE 
                    puntos = :puntos, 
                    faltas = :faltas, 
                    tirosTres = :tirosTres";
            
            // Preparamos la consulta
            $stmt = $this->PDO->prepare($sql);
            
            // Asignamos los parámetros
            $stmt->bindParam(':idPartido', $idPartido, PDO::PARAM_INT);
            $stmt->bindParam(':idJugador', $idJugador, PDO::PARAM_INT);
            $stmt->bindParam(':puntos', $puntos, PDO::PARAM_INT);
            $stmt->bindParam(':faltas', $faltas, PDO::PARAM_INT);
            $stmt->bindParam(':tirosTres', $tirosTres, PDO::PARAM_INT);

            // Ejecutamos la consulta
            return $stmt->execute(); // Retorna el resultado de la ejecución
        } catch (PDOException $e) {
            // En caso de error, logueamos el error y devolvemos false
            error_log('Error al insertar puntaje del jugador: ' . $e->getMessage());
            return false;
        }
    }   
    
    /**
     * Método para obtener todos los jugadores de todos los torneos del usuario en sesión.
     * 
     * @param int $userId El identificador único del usuario organizador.
     * @return array Lista de todos los jugadores de los torneos del usuario.
     */
    public function getAllPlayersByUser($usuarioOrganizador) {
        // Consulta SQL con un marcador de parámetro
        $query = "
            SELECT j.*
            FROM jugadores j
            INNER JOIN equipos e ON j.idEquipo = e.idEquipo
            INNER JOIN torneos t ON e.idTorneo = t.idTorneo
            WHERE t.usuario_organizador = :usuario_organizador
        ";
        
        // Prepara la consulta
        $stmt = $this->PDO->prepare($query);
        
        // Verifica si el valor de $usuarioOrganizador es válido (debe ser un string)
        if (is_string($usuarioOrganizador)) {
            // Asigna el valor del parámetro de manera explícita
            $stmt->bindParam(':usuario_organizador', $usuarioOrganizador, PDO::PARAM_STR);
        } else {
            // Si el valor no es válido, lanza un error o devuelve un resultado vacío
            throw new Exception("El usuario organizador debe ser una cadena de texto.");
        }
    
        // Ejecuta la consulta
        $stmt->execute();
        
        // Obtiene todos los jugadores asociados con el organizador
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Devuelve todos los jugadores de los torneos del usuario
    }
    

}
?>
