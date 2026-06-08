<?php
session_start();

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

include_once('./template/header.php');
require_once('../../controllers/tournamentsController.php');

// Verificar el parámetro idTorneo
$idTorneo = isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo']) ? $_GET['idTorneo'] : 0;

if ($idTorneo == 0) {
    header('Location: results.php');
    exit;
}

// Obtener la información del torneo desde el controlador
$tournamentsController = new TournamentsController();
$tournament = $tournamentsController->getTournamentById($idTorneo);

if (!$tournament) {
    header('Location: results.php');
    exit;
}

// Obtener el standing del torneo desde la API
$standingApiUrl = "/FINAL/API/getTournamentStandings.php?idTorneo=" . urlencode($idTorneo);
$standing = [];

try {
    $standingResponse = file_get_contents($standingApiUrl);
    if ($standingResponse) {
        $standing = json_decode($standingResponse, true);
    }
} catch (Exception $e) {
    $standing = [];
}

?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Historial del Torneo: <?= htmlspecialchars($tournament['nombre']); ?></h2>
        <a href="results.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Tabla de historial -->
    <div class="table-responsive mt-4">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Equipo</th>
                    <th>Partidos Jugados</th>
                    <th>Partidos Ganados</th>
                    <th>Partidos Perdidos</th>
                    <th>Partidos Perdidos por Default</th>
                    <th>Puntos a Favor</th>
                    <th>Puntos en Contra</th>
                    <th>Diferencia de Puntos</th>
                    <th>Puntaje</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($standing)): ?>
                    <?php foreach ($standing as $index => $team): ?>
                        <?php 
                            // Si el equipo tiene 0 partidos jugados, se aplica la clase table-danger
                            $rowClass = $team['juegosJugados'] == 0 ? 'table-danger' : '';
                        ?>
                        <tr class="<?= $rowClass; ?>">
                            <td><?= $index + 1; ?></td>
                            <td><?= htmlspecialchars($team['nombreEquipo']); ?></td>
                            <td><?= htmlspecialchars($team['juegosJugados']); ?></td>
                            <td><?= htmlspecialchars($team['partidosGanados']); ?></td>
                            <td><?= htmlspecialchars($team['partidosPerdidos']); ?></td>
                            <td><?= htmlspecialchars($team['partidosDefault']); ?></td>
                            <td><?= htmlspecialchars($team['puntosFavor']); ?></td>
                            <td><?= htmlspecialchars($team['puntosContra']); ?></td>
                            <td><?= htmlspecialchars($team['diferenciaPuntos']); ?></td>
                            <td><?= htmlspecialchars($team['puntaje']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center">No hay información disponible para este torneo.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
