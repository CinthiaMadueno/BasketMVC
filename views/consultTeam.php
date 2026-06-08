<?php
// Iniciar la sesión
session_start();

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Incluir los controladores necesarios
require_once('../controllers/teamsController.php');
require_once('../controllers/playersController.php');

// Obtener el ID del equipo desde la URL, validando que sea un número entero
$idEquipo = isset($_GET['idEquipo']) && ctype_digit($_GET['idEquipo']) ? $_GET['idEquipo'] : 0;

// Crear una instancia del controlador de equipos
$teamsController = new TeamsController();

// Validar si el equipo existe
$team = $teamsController->getTeamDetails($idEquipo);
if (!$team) {
    // Redirigir a la página de standings si el equipo no existe
    header('Location: standings.php');
    exit;
}

// Crear una instancia del controlador de jugadores
$playersController = new PlayersController();

// Obtener los jugadores del equipo
$players = $playersController->getPlayersByTeam($idEquipo);
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Detalles del Equipo - <?= htmlspecialchars($team['nombre']); ?></h2>
        <img src="<?= htmlspecialchars($team['logo']); ?>" alt="Logo del equipo" class="img-fluid" style="max-width: 150px;">
        <div class="mt-3">
            <p><strong>Partidos Ganados:</strong> <?= htmlspecialchars($team['partidosGanados']); ?></p>
            <p><strong>Partidos Perdidos:</strong> <?= htmlspecialchars($team['partidosPerdidos']); ?></p>
            <p><strong>Puntos a Favor:</strong> <?= htmlspecialchars($team['puntosFavor']); ?></p>
            <p><strong>Puntos en Contra:</strong> <?= htmlspecialchars($team['puntosContra']); ?></p>
            <p><strong>Diferencia de Puntos:</strong> <?= htmlspecialchars($team['diferenciaPuntos']); ?></p>
            <p><strong>Puntaje:</strong> <?= htmlspecialchars($team['puntaje']); ?></p>
        </div>
        <a href="standings.php?idTorneo=<?= htmlspecialchars($team['idTorneo']); ?>" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver al Standing
        </a>
    </div>

    <div class="table-responsive mt-4">
        <h3 class="mb-3">Jugadores del Equipo</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nombre Completo</th>
                    <th>Puntos Anotados</th>
                    <th>Tiros de 3 Pts</th>
                    <th>Faltas Cometidas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($players)): ?>
                    <?php foreach ($players as $player): ?>
                        <tr>
                            <td>
                                <img src="<?= htmlspecialchars($player['foto']); ?>" alt="Foto del jugador" class="img-fluid" style="max-width: 50px;">
                            </td>
                            <td><?= htmlspecialchars($player['nombreCompleto']); ?></td>
                            <td><?= htmlspecialchars($player['puntosAnotados']); ?></td>
                            <td><?= htmlspecialchars($player['tiros3pts']); ?></td>
                            <td><?= htmlspecialchars($player['faltasCometidas']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No hay jugadores registrados para este equipo.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once('./template/footer.php'); ?>
