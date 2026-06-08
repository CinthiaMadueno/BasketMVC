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
require_once('../../controllers/matchesController.php');
require_once('../../controllers/teamsController.php');
require_once('../../controllers/daysController.php');

/**
 * Obtiene el ID del torneo y el ID de la jornada desde la URL.
 * Si no se proporcionan, redirige a la página de resultados con el ID del torneo.
 * 
 * @var int|null $idTorneo ID del torneo.
 * @var int|null $idJornada ID de la jornada.
 */
$idTorneo = isset($_GET['idTorneo']) ? $_GET['idTorneo'] : null;
$idJornada = isset($_GET['idJornada']) ? $_GET['idJornada'] : null;

/**
 * Verifica si se han proporcionado un ID de torneo y un ID de jornada válidos.
 * Si no, redirige a la página de agregar resultados.
 */
if (!$idTorneo || !$idJornada) {
    header('Location: addResults.php?idTorneo=' . $idTorneo);
    exit();
}

/**
 * Crea una instancia del controlador de partidos y obtiene los juegos de la jornada especificada.
 * 
 * @var MatchesController $gameController Controlador para gestionar partidos.
 * @var array $juegos Lista de juegos obtenidos de la jornada.
 */
$gameController = new MatchesController();
$juegos = $gameController->getMatchesByDay($idJornada); // Obtén los juegos

/**
 * Crea una instancia del controlador de equipos.
 * 
 * @var TeamsController $teamsController Controlador para gestionar equipos.
 */
$teamsController = new TeamsController();

/**
 * Crea una instancia del controlador de días y obtiene el nombre de la jornada especificada.
 * 
 * @var DaysController $dayController Controlador para gestionar jornadas.
 * @var string|null $nombreJornada Nombre de la jornada obtenida.
 */
$dayController = new DaysController();
$nombreJornada = $dayController->getDayById($idJornada);
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <!-- Mensajes de Error o Confirmación -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message']; ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php elseif (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <h1 class="text-center mb-4">Juegos de <?= $nombreJornada['nombre'] ?></h1>
        <a href="addResults.php?idTorneo=<?= $idTorneo ?>" class="btn btn-secondary mb-4">
            <i class="fas fa-arrow-left"></i> Volver a Jornadas
        </a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Equipo 1</th>
                <th>Equipo 2</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Sede</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($juegos)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">No hay juegos disponibles para esta jornada.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($juegos as $juego): 
                    $equipoLocal = $teamsController->getTeamById($juego['idEquipoLocal']);
                    $equipoVisitante = $teamsController->getTeamById($juego['idEquipoVisitante']);
                ?>
                    <tr>
                        <td><?= $equipoLocal['nombre'] ?></td>
                        <td><?= $equipoVisitante['nombre'] ?></td>
                        <td><?= $juego['fecha'] ?></td>
                        <td><?= $juego['hora'] ?></td>
                        <td><?= $juego['sede'] ?></td>
                        <td>
                            <a href="addPlayerResult.php?idTorneo=<?= $idTorneo ?>&idPartido=<?= $juego['idPartido'] ?>" class="btn btn-info btn-sm">Registrar Resultado</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (empty($juegos)): ?>
        <div class="alert alert-info text-center">
            Actualmente no hay juegos para esta jornada.
        </div>
    <?php endif; ?>
</div>


<?php include_once('./template/footer.php'); ?>
