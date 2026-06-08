<?php
// Iniciar la sesión
session_start();

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Incluir los controladores necesarios
require_once('../controllers/matchesController.php');
require_once('../controllers/teamsController.php');
require_once('../controllers/tournamentsController.php'); // Incluir el controlador de torneos


// Crear una instancia del controlador de partidos
$matchesController = new MatchesController();

// Obtener el ID del torneo desde la URL, validando que sea un número entero
$idTorneo = isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo']) ? $_GET['idTorneo'] : 0;

// Obtener la semana actual
$currentWeek = date('W');

// Obtener la semana desde la URL, validando que sea un número entero
$week = isset($_GET['week']) && ctype_digit($_GET['week']) ? $_GET['week'] : $currentWeek;

// Validar que el torneo existe y pertenece al usuario o contexto actual
if ($idTorneo === 0) {
    // Redirigir a la página de consulta de torneos si el ID del torneo no es válido
    header('Location: consultTournaments.php');
    exit;
}

// Crear una instancia del controlador de torneos
$tournamentsController = new TournamentsController();

// Obtener el nombre del torneo
$tournament = $tournamentsController->getTournamentById($idTorneo);
$tournamentName = $tournament ? $tournament['nombre'] : 'Torneo no encontrado';

// Obtener los partidos programados para la semana especificada
$matches = $matchesController->getMatchesByWeek($week, $idTorneo);

// Crear una instancia del controlador de equipos
$teamsController = new TeamsController();
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><?= htmlspecialchars($tournamentName); ?></h2>
        <h3><i class="fas fa-list"></i> Rol de Juegos - Semana <?= htmlspecialchars($week); ?></h3>
        <a href="consultTournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <!-- Botón de semana anterior -->
        <a href="?idTorneo=<?= htmlspecialchars($idTorneo); ?>&week=<?= htmlspecialchars($week - 1); ?>" 
           class="btn btn-primary <?= $week <= 1 ? 'disabled' : ''; ?>">
           <i class="fas fa-chevron-left"></i> Semana anterior
        </a>
        
        <!-- Botón de semana siguiente -->
        <a href="?idTorneo=<?= htmlspecialchars($idTorneo); ?>&week=<?= htmlspecialchars($week + 1); ?>" 
           class="btn btn-primary <?= $week >= $currentWeek ? 'disabled' : ''; ?>">
           Semana siguiente <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <div class="table-responsive mt-4">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Equipo Local</th>
                    <th>Equipo Visitante</th>
                    <th>Hora</th>
                    <th>Lugar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($matches)): ?>
                    <?php foreach ($matches as $match): 
                        $equipoLocal = $teamsController->getTeamById($match['idEquipoLocal']);
                        $equipoVisitante = $teamsController->getTeamById($match['idEquipoVisitante']);
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($match['fecha']); ?></td>
                            <td><?= htmlspecialchars($equipoLocal['nombre']); ?></td>
                            <td><?= htmlspecialchars($equipoVisitante['nombre']); ?></td>
                            <td><?= htmlspecialchars($match['hora']); ?></td>
                            <td><?= htmlspecialchars($match['sede']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No hay partidos programados para esta semana.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="printmatch.php?week=<?= htmlspecialchars($week); ?>&idTorneo=<?= htmlspecialchars($idTorneo); ?>" class="btn btn-success mt-4">
        <i class="fas fa-print"></i> Imprimir en PDF
    </a>

</div>

<?php include_once('./template/footer.php'); ?>
