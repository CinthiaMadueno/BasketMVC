<?php
// Iniciar la sesión
session_start();

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Incluir los controladores necesarios
require_once('../controllers/teamsController.php');
require_once('../controllers/playersController.php');

// Obtener el ID del torneo desde la URL, validando que sea un número entero
$idTorneo = isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo']) ? $_GET['idTorneo'] : null;

// Obtener el ID del equipo desde la URL, validando que sea un número entero
$idEquipo = isset($_GET['idEquipo']) && ctype_digit($_GET['idEquipo']) ? $_GET['idEquipo'] : null;

// Verificar si el ID del equipo o el ID del torneo son nulos
if (!$idEquipo || !$idTorneo) {
    // Redirigir a la página de standings del torneo si los IDs no son válidos
    header('Location: tournamentStanding.php?idTorneo=' . urlencode($idTorneo));
    exit();
}


$teamsController = new TeamsController();
// Obtiene los datos básicos del equipo por su ID
$team = $teamsController->getTeamById($idEquipo);

$playersController = new PlayersController();

if (!$team) {
    header('Location: tournamentStanding.php?idTorneo=' . urlencode($idTorneo));
    exit();
}

// Obtiene el standing general para el torneo y luego filtra el equipo específico
$standing = $teamsController->getCalculatedStanding($idTorneo);

// Buscar el equipo específico dentro del standing
$teamStanding = null;
foreach ($standing as $s) {
    if ($s['idEquipo'] == $idEquipo) {
        $teamStanding = $s;
        break;
    }
}

if (!$teamStanding) {
    header('Location: tournamentStanding.php?idTorneo=' . urlencode($idTorneo));
    exit();
}

$players = $playersController->getPlayersByTeam($idEquipo); 


?>

<div class="container mt-5">
    <a href="tournamentStanding.php?idTorneo=<?= $idTorneo ?>" class="btn btn-secondary mb-4"><i class="fas fa-arrow-left"></i> Volver al Standing</a>


    <h1 class="text-center mb-4 text-success"><i class="fas fa-trophy"></i> <?= htmlspecialchars($team['nombre']); ?></h1>

    <!-- Información del equipo -->
    <div class="row mb-4">
        <div class="col-md-4 text-center">
            <img src="<?= htmlspecialchars('organizerViews/' . $team['logotipo']); ?>" alt="Logo del Equipo" style="max-width: 150px;">
        </div>
        <div class="col-md-4">
            <p><i class="fas fa-check-circle text-success"></i> <strong>Partidos Ganados:</strong> <?= $teamStanding['partidosGanados']; ?></p>
            <p><i class="fas fa-times-circle text-danger"></i> <strong>Partidos Perdidos:</strong> <?= $teamStanding['partidosPerdidos']; ?></p>
            <p><i class="fas fa-arrow-up text-warning"></i> <strong>Puntos a Favor:</strong> <?= $teamStanding['puntosFavor']; ?></p>
        </div>
        <div class="col-md-4">
            <p><i class="fas fa-arrow-down text-danger"></i> <strong>Puntos en Contra:</strong> <?= $teamStanding['puntosContra']; ?></p>
            <p><i class="fas fa-balance-scale text-primary"></i> <strong>Diferencia de Puntos:</strong> <?= $teamStanding['diferenciaPuntos']; ?></p>
            <p><i class="fas fa-star text-warning"></i> <strong>Puntaje:</strong> <?= $teamStanding['puntaje']; ?></p>
        </div>
    </div>

    <h4 class="text-center mb-4 text-success"><i class="fas fa-users"></i> Jugadores</h4>

    <!-- Tabla de jugadores -->
    <table class="table table-hover table-striped mb-4">
        <thead class="table-light">
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Puntos Anotados</th>
                <th>Tiros de 3 Anotados</th>
                <th>Faltas Cometidas</th>
            </tr>
        </thead>
        <tbody>
    <?php foreach ($players as $player): 
        // Obtener los resultados del jugador
        $puntaje = $playersController->getPlayerResults($player['idJugador']);

        // Validar si los resultados existen
        if (!$puntaje) {
            $puntaje = ['puntos' => '0', 'tirosTres' => '0', 'faltas' => '0']; // Establecer valores por defecto si no existen
        }
    ?>
        <tr>
            <td>
                <img src="<?= htmlspecialchars('organizerViews/' . $player['foto']); ?>" alt="Foto" class="img-fluid rounded-circle" style="max-width: 70px; max-height: 70px;">
            </td>
            <td><?= htmlspecialchars($player['nombre'] . ' ' . $player['apellidos']); ?></td>
            <td><?= isset($puntaje['totalPuntos']) ? $puntaje['totalPuntos'] : '0'; ?></td>
            <td><?= isset($puntaje['totalFaltas']) ? $puntaje['totalTirosTres'] : '0'; ?></td>
            <td><?= isset($puntaje['totalFaltas']) ? $puntaje['totalFaltas'] : '0'; ?></td>
        </tr>
    <?php endforeach; ?>
</tbody>

    </table>
</div>

<?php include_once('./template/footer.php'); ?>
