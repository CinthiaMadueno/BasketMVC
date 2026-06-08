<?php
// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir la configuración de la base de datos
require_once BASE_PATH . 'config/DataBase.php';

/**
 * Clase TournamentModel
 * 
 * Modelo para gestionar los torneos en la base de datos.
 * Proporciona métodos para agregar, obtener, actualizar y eliminar torneos,
 * así como para calcular standings y obtener información relacionada.
 */
class TournamentModel {
    public $PDO;

    /**
     * Constructor de la clase TournamentModel.
     * 
     * Establece la conexión con la base de datos.
     */
    public function __construct() {
        $conection = new DataBase();
        $this->PDO = $conection->connect();
    }

    /**
     * Método para agregar un nuevo torneo.
     * 
     * @param string $nombre Nombre del torneo.
     * @param string $logo_torneo URL del logotipo del torneo.
     * @param string $patrocinadores Lista de patrocinadores.
     * @param string $logos_patrocinadores Logotipos de los patrocinadores.
     * @param string $organizador Nombre del organizador del torneo.
     * @param string $sede Sede del torneo.
     * @param string $premio_1 Primer premio del torneo.
     * @param string $premio_2 Segundo premio del torneo.
     * @param string $premio_3 Tercer premio del torneo.
     * @param string $otro_premio Otro premio del torneo.
     * @param string $usuario_organizador Usuario del organizador.
     * @param string $contrasena_organizador Contraseña del organizador.
     * @return bool Retorna true si se insertó correctamente, false en caso contrario.
     */
    public function addTournament($nombre, $logo_torneo, $patrocinadores, $logos_patrocinadores, $organizador, 
                                    $sede, $premio_1, $premio_2, $premio_3, $otro_premio, $usuario_organizador, 
                                    $contrasena_organizador) {
        
        $query = "INSERT INTO torneos (nombre, logo_torneo, patrocinadores, logos_patrocinadores, 
                            organizador, sede, premio_1, premio_2, premio_3, otro_premio, 
                            usuario_organizador, contrasena_organizador)
                  VALUES (:nombre, :logo_torneo, :patrocinadores, :logos_patrocinadores, 
                        :organizador, :sede, :premio_1, :premio_2, :premio_3, :otro_premio, 
                        :usuario_organizador, :contrasena_organizador)";
        $stmt = $this->PDO->prepare($query);

        // Vincular los parámetros
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindValue(':logo_torneo', $logo_torneo);
        $stmt->bindValue(':patrocinadores', $patrocinadores);
        $stmt->bindValue(':logos_patrocinadores', $logos_patrocinadores);
        $stmt->bindValue(':organizador', $organizador);
        $stmt->bindValue(':sede', $sede);
        $stmt->bindValue(':premio_1', $premio_1);
        $stmt->bindValue(':premio_2', $premio_2);
        $stmt->bindValue(':premio_3', $premio_3);
        $stmt->bindValue(':otro_premio', $otro_premio);
        $stmt->bindValue(':usuario_organizador', $usuario_organizador);
        $stmt->bindValue(':contrasena_organizador', $contrasena_organizador);
        
        return $stmt->execute(); // Ejecutar la consulta y retornar el resultado
    }

    /**
     * Método para obtener todos los torneos de la base de datos.
     * 
     * @return array Array de torneos o un array vacío si no hay torneos.
     */
    public function getTournaments() {
        $query = "SELECT * FROM torneos";
        $stmt = $this->PDO->query($query);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los torneos
    }

    /**
     * Método para obtener un torneo específico por su ID.
     * 
     * @param int $id ID del torneo.
     * @ return array|null Array con los detalles del torneo o null si no existe.
     */
    public function getTournamentById($id) {
        $sql = "SELECT * FROM torneos WHERE idTorneo = :id";
        $stmt = $this->PDO->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $tournament = $stmt->fetch(PDO::FETCH_ASSOC);
    
        // Verificar si existe el campo 'logos_patrocinadores' y si tiene datos
        if (isset($tournament['logos_patrocinadores']) && !empty($tournament['logos_patrocinadores'])) {
            // Dividir la cadena separada por comas en un array
            $tournament['logos_patrocinadores'] = explode(',', $tournament['logos_patrocinadores']);
        } else {
            // Si no existe o está vacío, devolver un array vacío
            $tournament['logos_patrocinadores'] = [];
        }
    
        return $tournament; // Retorna los detalles del torneo
    }
    
    /**
     * Método para obtener los torneos organizados por un usuario específico.
     * 
     * @param string $usuarioOrganizador Usuario del organizador.
     * @return array Array de torneos organizados por el usuario.
     */
    public function getTournamentsByUser ($usuarioOrganizador) {
        $query = "SELECT * FROM torneos WHERE usuario_organizador = :usuario_organizador";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':usuario_organizador', $usuarioOrganizador, PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna un array (vacío si no hay resultados)
    }
    
    /**
     * Método para obtener el logotipo de un torneo por su ID.
     * 
     * @param int $id ID del torneo.
     * @return string|null URL del logotipo o null si no se encuentra.
     */
    public function getTournamentLogo($id) {
        $query = "SELECT logo_torneo FROM torneos WHERE idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['logo_torneo'] : null; // Retorna el logotipo o null
    }    

    /**
     * Método para obtener los logotipos de los patrocinadores de un torneo por su ID.
     * 
     * @param int $id ID del torneo.
     * @return string|null Logotipos de los patrocinadores o null si no se encuentra.
     */
    public function getTournamentSponsorLogos($id) {
        $query = "SELECT logos_patrocinadores FROM torneos WHERE idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['logos_patrocinadores'] : null; // Retorna los logotipos o null
    }
    
    /**
     * Método para actualizar los datos de un torneo.
     * 
     * @param int $id ID del torneo a actualizar.
     * @param array $datos Nuevos datos del torneo.
     * @return bool Retorna true si la actualización fue exitosa, false en caso contrario.
     */
    public function updateTournament($id, $datos) {
        // Extraemos los valores del array asociativo $datos
        $nombre = $datos['nombre'];
        $logo_torneo = isset($datos['logoTorneo']) && !empty($datos['logoTorneo']) ? $datos['logoTorneo'] : null;
        $patrocinadores = $datos['patrocinadores'];
        $logos_patrocinadores = isset($datos['logosPatrocinadores']) && !empty($datos['logosPatrocinadores']) ? $datos['logosPatrocinadores'] : null;
        $organizador = $datos['organizador'];
        $sede = $datos['sede'];
        $premio_1 = $datos['premio1'];
        $premio_2 = $datos['premio2'];
        $premio_3 = $datos['premio3'];
        $otro_premio = $datos['otroPremio'];
        $usuario_organizador = $datos['usuarioOrganizador'];
        $contrasena_organizador = isset($datos['contraseñaOrganizador']) && !empty($datos['contraseñaOrganizador']) ? $datos['contraseñaOrganizador'] : null;
    
        // Preparamos la parte de la consulta que cambiará dependiendo de los valores
        $setClause = "SET nombre = :nombre, 
                      patrocinadores = :patrocinadores, 
                      organizador = :organizador, 
                      sede = :sede, 
                      premio_1 = :premio_1, 
                      premio_2 = :premio_2, 
                      premio_3 = :premio_3, 
                      otro_premio = :otro_premio, 
                      usuario_organizador = :usuario_organizador";
        
        // Añadimos los campos de logo solo si se proporcionan
        if ($logo_torneo !== null) {
            $setClause .= ", logo_torneo = :logo_torneo";
        }

        if ($logos_patrocinadores !== null) {
            $setClause .= ", logos_patrocinadores = :logos_patrocinadores";
        }
    
        // Añadimos la contraseña solo si se proporciona
        if ($contrasena_organizador !== null) {
            $setClause .= ", contrasena_organizador = :contrasena_organizador";
        }
    
        // Consulta SQL para actualizar los datos del torneo
        $sql = "UPDATE torneos 
                $setClause 
                WHERE idTorneo = :idTorneo"; // Aquí usamos el ID del torneo para especificar qué registro actualizar
    
        // Preparar la consulta
        $stmt = $this->PDO->prepare($sql);
    
        // Vincular los parámetros con los valores
        $stmt->bindValue(':idTorneo', $id, PDO::PARAM_INT); // Es importante vincular el ID
        $stmt->bindValue(':nombre', $nombre);
        $stmt->bindValue(':patrocinadores', $patrocinadores);
        $stmt->bindValue(':organizador', $organizador);
        $stmt->bindValue(':sede', $sede);
        $stmt->bindValue(':premio_1', $premio_1);
        $stmt->bindValue(':premio_2', $premio_2);
        $stmt->bindValue(':premio_3', $premio_3);
        $stmt->bindValue(':otro_premio', $otro_premio);
        $stmt->bindValue(':usuario_organizador', $usuario_organizador);
    
        // Vincular los campos opcionales solo si están presentes
        if ($logo_torneo !== null) {
            $stmt->bindValue(':logo_torneo', $logo_torneo);
        }
        if ($logos_patrocinadores !== null) {
            $stmt->bindValue(':logos_patrocinadores', $logos_patrocinadores);
        }
        if ($contrasena_organizador !== null) {
            $stmt->bindValue(':contrasena_organizador', $contrasena_organizador);
        }
    
        // Ejecutar la consulta y verificar si fue exitosa
        if ($stmt->execute()) {
            return true; // Retorna true si la actualización fue exitosa
        } else {
            return false; // Retorna false si hubo un error
        }
    }   
    
    /**
     * Método para eliminar un torneo de la base de datos.
     * 
     * @param int $id ID del torneo a eliminar.
     * @return bool True si la eliminación fue exitosa, false si ocurrió un error.
     */
    public function deleteTournament($idTorneo) {
        $query = "DELETE FROM torneos WHERE idTorneo = :idTorneo";
        $stmt = $this->PDO->prepare($query);
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        return $stmt->execute(); // Ejecutar la consulta y retornar el resultado
    }

    /**
     * Método para obtener los standings de un torneo.
     * 
     * @param int $idTorneo ID del torneo.
     * @return array Lista de standings del torneo.
     */
    public function getTournamentStandings($idTorneo) {
        $stmt = $this->PDO->prepare("
            SELECT 
                e.idEquipo, 
                e.nombre AS nombreEquipo,
                IFNULL(SUM(CASE WHEN enf.idEquipo1 = e.idEquipo THEN enf.cantidad ELSE 0 END), 0) AS puntosFavor,
                IFNULL(SUM(CASE WHEN enf.idEquipo2 = e.idEquipo THEN enf.cantidad ELSE 0 END),  0) AS puntosContra,
                IFNULL(SUM(
                    CASE 
                        WHEN enf.idEquipo1 = e.idEquipo THEN enf.cantidad - (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo2 = e.idEquipo)
                        WHEN enf.idEquipo2 = e.idEquipo THEN enf.cantidad - (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo1 = e.idEquipo)
                        ELSE 0
                    END
                ), 0) AS diferenciaPuntos,
                COUNT(CASE 
                    WHEN enf.idEquipo1 = e.idEquipo AND enf.cantidad > (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo2 = e.idEquipo)
                    OR enf.idEquipo2 = e.idEquipo AND enf.cantidad > (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo1 = e.idEquipo)
                    THEN 1 ELSE NULL
                END) AS partidosGanados,
                COUNT(CASE 
                    WHEN enf.idEquipo1 = e.idEquipo AND enf.cantidad < (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo2 = e.idEquipo)
                    OR enf.idEquipo2 = e.idEquipo AND enf.cantidad < (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo1 = e.idEquipo)
                    THEN 1 ELSE NULL
                END) AS partidosPerdidos,
                COUNT(CASE 
                    WHEN enf.idEquipo1 = e.idEquipo OR enf.idEquipo2 = e.idEquipo AND enf.cantidad = 0
                    THEN 1 ELSE NULL
                END) AS partidosDefault,
                (2 * COUNT(CASE 
                    WHEN (enf.idEquipo1 = e.idEquipo AND enf.cantidad > (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo2 = e.idEquipo))
                    OR (enf.idEquipo2 = e.idEquipo AND enf.cantidad > (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo1 = e.idEquipo))
                    THEN 1 ELSE NULL
                END)) + 
                (1 * COUNT(CASE 
                    WHEN (enf.idEquipo1 = e.idEquipo AND enf.cantidad < (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo2 = e.idEquipo))
                    OR (enf.idEquipo2 = e.idEquipo AND enf.cantidad < (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo1 = e.idEquipo))
                    THEN 1 ELSE NULL
                END)) AS puntaje,
                (COUNT(CASE 
                    WHEN enf.idEquipo1 = e.idEquipo AND enf.cantidad > (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo2 = e.idEquipo)
                    OR enf.idEquipo2 = e.idEquipo AND enf.cantidad > (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo1 = e.idEquipo)
                    THEN 1 ELSE NULL
                END) 
                + COUNT(CASE 
                    WHEN enf.idEquipo1 = e.idEquipo AND enf.cantidad < (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo2 = e.idEquipo)
                    OR enf.idEquipo2 = e.idEquipo AND enf.cantidad < (SELECT cantidad FROM enfrentamientos WHERE idEnfrentamiento = enf.idEnfrentamiento AND idEquipo1 = e.idEquipo)
                    THEN 1 ELSE NULL
                END) 
                + COUNT(CASE 
                    WHEN enf.idEquipo1 = e.idEquipo OR enf.idEquipo2 = e.idEquipo AND enf.cantidad = 0
                    THEN 1 ELSE NULL
                END)) AS juegosJugados
            FROM equipos e
            LEFT JOIN enfrentamientos enf ON e.idEquipo = enf.idEquipo1 OR e.idEquipo = enf.idEquipo2
            WHERE e.idTorneo = :idTorneo
            GROUP BY e.idEquipo
            ORDER BY juegosJugados ASC
        ");
        
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los standings del torneo
    }
}
?>