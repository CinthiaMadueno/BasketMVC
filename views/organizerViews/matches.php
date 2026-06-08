<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

include_once('./template/header.php');
require_once('../../controllers/teamsController.php');
require_once('../../controllers/matchesController.php');
require_once('../../controllers/daysController.php');

/**
 * Obtiene el ID del torneo desde la URL o la sesión.
 * Si se proporciona, se guarda en la sesión.
 * Si no es válido, se redirige a la página de torneos con un mensaje de error.
 * 
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? $_SESSION['idTorneo'] ?? null;

if ($idTorneo) {
    $_SESSION['idTorneo'] = $idTorneo;  // Guardar el idTorneo en la sesión
} else {
    $_SESSION['error'] = 'El ID del torneo no es válido.';
    header('Location: tournaments.php');
    exit();
}

/**
 * Crea una instancia del controlador de partidos y obtiene la lista de partidos por torneo.
 * 
 * @var MatchesController $controllerMatches Controlador para gestionar partidos.
 * @var array $partidos Lista de partidos obtenidos.
 */
$controllerMatches = new MatchesController();
$partidos = $controllerMatches->getMatchesByTournament($idTorneo);

/**
 * Crea una instancia del controlador de equipos y obtiene los equipos usando el idTorneo.
 * 
 * @var TeamsController $controllerTeams Controlador para gestionar equipos.
 * @var array $equipos Lista de equipos obtenidos.
 */
$controllerTeams = new TeamsController();
$equipos = $controllerTeams->getTeamsByTournament($idTorneo);

/**
 * Crea una instancia del controlador de días y obtiene las jornadas del torneo.
 * 
 * @var DaysController $daysController Controlador para gestionar jornadas.
 * @var array $jornadas Lista de jornadas obtenidas.
 */
$daysController = new DaysController();
$jornadas = $daysController->showDays($idTorneo); // Método que obtiene las jornadas

// Verifica si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Separar el idJornada y la fecha de la jornada
    $jornadaData = explode('|', $_POST['jornada']);
    $idJornada = $jornadaData[0] ?? null;
    $fechaJornada = $jornadaData[1] ?? null;

    // Validar que se haya seleccionado una jornada válida
    if (!$idJornada || !$fechaJornada) {
        $_SESSION['error'] = 'La jornada seleccionada no es válida.';
        header("Location: matches.php?idTorneo=" . $idTorneo);
        exit();
    }

    // Recoger datos del formulario
    $datosPartido = [
        'idTorneo' => $_POST['idTorneo'],
        'idEquipoLocal' => $_POST['idEquipoLocal'],
        'idEquipoVisitante' => $_POST['idEquipoVisitante'],
        'fecha' => $fechaJornada, // Usar la fecha de la jornada
        'hora' => $_POST['hora'],
        'categoria' => $_POST['categoria'],
        'tipoJuego' => $_POST['tipoJuego'],
        'sede' => $_POST['sede'],
        'idJornada' => $idJornada // Agregar el idJornada
    ];

    // Validar que los equipos pertenezcan a la categoría seleccionada
    if (!$controllerMatches->validateTeamsInCategory(
        $datosPartido['idEquipoLocal'], 
        $datosPartido['idEquipoVisitante'], 
        $datosPartido['idTorneo'], 
        $datosPartido['categoria']
    )) {
        $_SESSION['error'] = 'Los equipos seleccionados no pertenecen a la categoría seleccionada.';
        header("Location: matches.php?idTorneo=" . $idTorneo);
        exit();
    }

    // Intentar insertar el partido
    if ($controllerMatches->insertMatch($datosPartido)) {
        $_SESSION['success'] = 'Partido registrado correctamente.';
        header("Location: matches.php?idTorneo=" . $idTorneo);
        exit();
    } else {
        $_SESSION['error'] = 'Error al registrar el partido.';
        header("Location: matches.php?idTorneo=" . $idTorneo);
        exit();
    }
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-calendar"></i> Lista de Partidos
        </h2>
        <a href="tournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addMatchModal">
            <i class="fas fa-calendar-plus"></i> Agregar Partido
        </button>
    </div>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center fw-semibold">
            <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center fw-semibold">
            <?= $_SESSION['error'] ?>
            
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Lista de partidos -->
    <div class="table-responsive mt-4">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Jornada</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Equipo Local</th>
                    <th>Equipo Visitante</th>
                    <th>Categoría</th>
                    <th>Tipo de Juego</th>
                    <th>Sede</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($partidos)): ?>
                    <?php foreach ($partidos as $partido): ?>
                        <tr>
                            <td><?= htmlspecialchars($partido['nombreJornada']) ?></td>
                            <td><?= htmlspecialchars($partido['fecha']) ?></td>
                            <td><?= htmlspecialchars($partido['hora']) ?></td>
                            <td><?= htmlspecialchars($partido['equipoLocal']) ?></td>
                            <td><?= htmlspecialchars($partido['equipoVisitante']) ?></td>
                            <td><?= htmlspecialchars($partido['categoria']) ?></td>
                            <td><?= htmlspecialchars($partido['tipoJuego']) ?></td>
                            <td><?= htmlspecialchars($partido['sede']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No hay partidos registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para agregar partido -->
<div class="modal fade" id="addMatchModal" tabindex="-1" aria-labelledby="addMatchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMatchModalLabel">
                    <i class="fas fa-calendar-plus"></i> Agregar Nuevo Partido
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" name="idTorneo" value="<?= $idTorneo ?>">
                    <!-- Primera columna -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="categoria" class="form-label">
                                <i class="fas fa-th-list"></i> Categoría
                            </label>
                            <select id="categoria" name="categoria" class="form-select" required>
                                <option value="">Selecciona una categoría</option>
                                <option value="1era Fuerza">1era Fuerza</option>
                                <option value="2da Fuerza">2da Fuerza</option>
                                <option value="Libre">Libre</option>
                                <option value="Veteranos">Veteranos</option>
                                <option value="Empresarial">Empresarial</option>
                                <option value="Infantil">Infantil</option>
                                <option value="Juvenil">Juvenil</option>
                                <option value="MiniBasket">MiniBasket</option>
                                <option value="Femenil">Femenil</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="idEquipoLocal" class="form-label">Equipo Local</label>
                            <select name="idEquipoLocal" id="idEquipoLocal" class="form-select" required>
                                <option value="">Seleccione un equipo</option>
                                <?php foreach ($equipos as $equipo): ?>
                                    <option value="<?= htmlspecialchars($equipo['idEquipo']) ?>"><?= htmlspecialchars($equipo['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tipoJuego" class="form-label">Tipo de Juego</label>
                            <select name="tipoJuego" id="tipoJuego" class="form-select" required>
                                <option value="Regular">Juego Regular</option>
                                <option value="Exhibicion">Juego de Exhibición</option>
                                <option value="Playoff">Play-Off</option>
                                <option value="Semifinal">Semifinal</option>
                                <option value="Final">Final</option>
                            </select>
                        </div>
                    </div>
                    <!-- Segunda columna --> 
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jornada" class="form-label">Jornada</label>
                            <select name="jornada" id="jornada" class="form-select" required>
                                <option value="" disabled selected>Selecciona una jornada</option>
                                <?php foreach ($jornadas as $jornada): ?>
                                    <option value="<?= htmlspecialchars($jornada['idJornada']) ?>|<?= htmlspecialchars($jornada['fecha']) ?>">
                                        <?= htmlspecialchars($jornada['nombre']) ?> - <?= htmlspecialchars($jornada['fecha']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="hora" class="form-label">Hora</label>
                            <input type="time" name="hora" id="hora" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="idEquipoVisitante" class="form-label">Equipo Visitante</label>
                            <select name="idEquipoVisitante" id="idEquipoVisitante" class="form-select" required>
                                <option value="">Seleccione un equipo</option>
                                <?php foreach ($equipos as $equipo): ?>
                                    <option value="<?= htmlspecialchars($equipo['idEquipo']) ?>"><?= htmlspecialchars($equipo['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="sede" class="form-label">Sede</label>
                            <input type="text" name="sede" id="sede" class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Registrar Partido</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<?php
    include_once('./template/footer.php');
?>
