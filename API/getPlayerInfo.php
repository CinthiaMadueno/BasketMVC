<?php
/**
 * Muestra los jugadores de un torneo específico.
 * 
 * Este script se conecta a la base de datos y recupera la información de los jugadores
 * que pertenecen a un torneo específico, basado en el idTorneo proporcionado en la solicitud GET.
 */

// Configuración para mostrar errores (opcional, útil en desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión a la base de datos (asegúrate de reemplazar con tus credenciales)
require_once('../config/DataBase.php');

/**
 * Verifica si la solicitud es de tipo GET y si el parámetro idTorneo es válido.
 */
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo'])) {
    $idTorneo = $_GET['idTorneo'];

    // Crear una nueva instancia de la clase DataBase para la conexión
    $connection = new DataBase();
    $PDO = $connection->connect();

    try {
        // Consulta SQL para obtener los jugadores de un torneo específico
        $stmt = $PDO->prepare("            
            SELECT 
                jugadores.nombre,
                jugadores.apellidos,
                jugadores.fechaNacimiento,
                jugadores.correo,
                jugadores.telefono,
                jugadores.foto,
                equipos.nombre AS equipo
            FROM jugadores
            INNER JOIN equipos ON jugadores.idEquipo = equipos.idEquipo
            INNER JOIN torneos ON equipos.idTorneo = torneos.idTorneo
            WHERE torneos.idTorneo = :idTorneo
        ");

        // Vincular el parámetro idTorneo y ejecutar la consulta
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();

        // Obtener todos los resultados de la consulta
        $players = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Establecer el tipo de contenido de la respuesta como JSON
        header('Content-Type: application/json');
        // Devolver los resultados en formato JSON
        echo json_encode($players);

    } catch (PDOException $e) {
        // Manejo de errores en caso de fallo en la consulta
        http_response_code(500);
        echo json_encode(['error' => 'Error al consultar la base de datos.', 'details' => $e->getMessage()]);
    }
} else {
    // Manejo de solicitudes inválidas
    http_response_code(400);
    echo json_encode(['error' => 'Solicitud inválida. Asegúrese de enviar un idTorneo válido.']);
}