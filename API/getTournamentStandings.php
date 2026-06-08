<?php
/**
 * Script para obtener la clasificación de equipos en un torneo específico.
 * 
 * Este script se conecta a la base de datos y recupera la información de los equipos
 * que participan en un torneo específico, calculando estadísticas como puntos a favor,
 * puntos en contra, diferencia de puntos, partidos ganados, perdidos y puntaje total.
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
        // Consulta SQL para obtener la clasificación de los equipos en el torneo
        $stmt = $PDO->prepare("
        SELECT 
            equipos.idEquipo, 
            equipos.nombre AS nombreEquipo,
            SUM(CASE 
                WHEN juegos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal > juegos.puntosVisitante THEN juegos.puntosLocal
                WHEN juegos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante > juegos.puntosLocal THEN juegos.puntosVisitante
                ELSE 0
            END) AS puntosFavor,

            SUM(CASE 
                WHEN juegos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal < juegos.puntosVisitante THEN juegos.puntosVisitante
                WHEN juegos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante < juegos.puntosLocal THEN juegos.puntosLocal
                ELSE 0
            END) AS puntosContra,

            SUM(CASE 
                WHEN juegos.idEquipoLocal = equipos.idEquipo THEN (juegos.puntosLocal - juegos.puntosVisitante)
                WHEN juegos.idEquipoVisitante = equipos.idEquipo THEN (juegos.puntosVisitante - juegos.puntosLocal)
                ELSE 0 
            END) AS diferenciaPuntos,

            COUNT(CASE 
                WHEN juegos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal > juegos.puntosVisitante
                OR juegos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante > juegos.puntosLocal
                THEN 1 
            END) AS partidosGanados,

            COUNT(CASE 
                WHEN (juegos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal < juegos.puntosVisitante AND juegos.puntosLocal > 0)
                OR (juegos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante < juegos.puntosLocal AND juegos.puntosVisitante > 0)
                THEN 1 
            END) AS partidosPerdidos,

            COUNT(CASE 
                WHEN ((juegos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal = 0) OR 
                    (juegos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante = 0)) 
                THEN 1 
                ELSE NULL
            END) AS partidosDefault,

            (2 * COUNT(CASE 
                WHEN (juegos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal > juegos.puntosVisitante)
                OR (juegos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante > juegos.puntosLocal)
                THEN 1 
            END)) + 
            (1 * COUNT(CASE 
                WHEN (juegos.idEquipoLocal = equipos.idEquipo AND juegos.puntosLocal < juegos.puntosVisitante)
                OR (juegos.idEquipoVisitante = equipos.idEquipo AND juegos.puntosVisitante < juegos.puntosLocal)
                THEN 1 
            END)) AS puntaje,

            COUNT(juegos.idPartido) AS juegosJugados
            
        FROM equipos
        LEFT JOIN juegos 
            ON juegos.idEquipoLocal = equipos.idEquipo OR juegos.idEquipoVisitante = equipos.idEquipo
        LEFT JOIN partidos 
            ON juegos.idPartido = partidos.idPartido
        WHERE equipos.idTorneo = :idTorneo
        GROUP BY equipos.idEquipo
        ORDER BY puntaje DESC, diferenciaPuntos DESC;

    ");

        // Vincular el parámetro idTorneo y ejecutar la consulta
        $stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
        $stmt->execute();

        // Obtener resultados de la consulta
        $standings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Establecer el tipo de contenido de la respuesta como JSON
        header('Content-Type: application/json');
        // Devolver los resultados en formato JSON
        echo json_encode($standings);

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