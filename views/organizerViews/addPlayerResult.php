<?php
session_start();
include_once('./template/header.php');
include_once '../../controllers/matchesController.php';
include_once '../../controllers/playersController.php';
include_once '../../controllers/teamsController.php';

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

/**
 * Obtiene el ID del partido desde la URL o la sesión.
 * Si no se encuentra, redirige a la página de la jornada con un mensaje de error.
 */
if (isset($_GET['idPartido']) && !empty($_GET['idPartido'])) {
    $idPartido = filter_input(INPUT_GET, 'idPartido', FILTER_SANITIZE_NUMBER_INT);
    $_SESSION['idPartido'] = $idPartido; // Guardar en sesión para uso futuro
} elseif (isset($_SESSION['idPartido']) && !empty($_SESSION['idPartido'])) {
    $idPartido = $_SESSION['idPartido']; // Recuperar de la sesión si no está en la URL
} else {
    $_SESSION['error'] = "El ID del partido no está disponible.";
    header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
    exit();
}

/**
 * Obtiene el ID del torneo desde la URL o la sesión.
 * Si no se encuentra, redirige a la página de la jornada con un mensaje de error.
 */
if (isset($_GET['idTorneo']) && !empty($_GET['idTorneo'])) {
    $idTorneo = filter_input(INPUT_GET, 'idTorneo', FILTER_SANITIZE_NUMBER_INT);
    $_SESSION['idTorneo'] = $idTorneo; // Guardar en sesión para uso futuro
} elseif (isset($_SESSION['idTorneo']) && !empty($_SESSION['idTorneo'])) {
    $idTorneo = $_SESSION['idTorneo']; // Recuperar de la sesión si no está en la URL
} else {
    $_SESSION['error'] = "El ID del torneo no está disponible.";
    header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
    exit();
}

// Lógica para obtener datos del partido y los jugadores
$matchController = new MatchesController();
$partido = $matchController->getMatchById($idPartido); 

$idJornada = $partido['idJornada'];

$teamsController = new TeamsController();

if ($partido) {
    $idEquipoLocal = $partido['idEquipoLocal'];
    $idEquipoVisitante = $partido['idEquipoVisitante'];

    $playersController = new PlayersController();
    $playersLocal = $playersController->getPlayersByTeam($idEquipoLocal);  // Obtener jugadores del equipo local
    $playersVisitante = $playersController->getPlayersByTeam($idEquipoVisitante); // Obtener jugadores del equipo visitante
} else {
    $_SESSION['error'] = "No se encontró un partido con ese ID.";
    header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
    exit();
}

/**
 * Procesa el formulario de resultados del partido.
 * Valida la entrada y guarda los resultados y estadísticas de los jugadores.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verificar que ambos equipos tengan jugadores antes de continuar
    if (empty($playersLocal) || empty($playersVisitante)) {
        $_SESSION['error'] = "Ambos equipos deben tener jugadores para registrar los resultados.";
        header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
        exit();
    }

    // Inicializar variables
    $puntosLocal = 0;
    $puntosVisitante = 0;

    // Verificar si el checkbox de "esDefault" está seleccionado
    $esDefault = isset($_POST['esDefault']) ? 1 : 0;

    if ($esDefault) {
        // Determinar el equipo ganador por default
        if (isset($_POST['equipoDefault']) && $_POST['equipoDefault'] === 'local') {
            // Equipo local gana por default
            $puntosLocal = 20;
            $puntosVisitante = 0;
        } elseif (isset($_POST['equipoDefault']) && $_POST['equipoDefault'] === 'visitante') {
            // Equipo visitante gana por default
            $puntosVisitante = 20;
            $puntosLocal = 0;
        } else {
            // No se seleccionó un equipo ganador correctamente
            $_SESSION['error'] = "Debe seleccionar qué equipo ganó por default.";
            header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
            exit();
        }
    } else {
        // Obtener los valores del marcador desde el formulario (solo si no es default)
        $puntosLocal = $_POST['marcadorLocal'] ?? 0;
        $puntosVisitante = $_POST['marcadorVisitante'] ?? 0;

        // Validar que se ingresaron los puntos
        if (empty($puntosLocal) || empty($puntosVisitante)) {
            $_SESSION['error'] = "Debe ingresar los puntos para ambos equipos.";
            header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
            exit();
        }
    }

    // Llamar a la función para insertar el marcador
    $resultadoMarcador = $matchController->insertarMarcador($idPartido, $idEquipoLocal, $idEquipoVisitante, $puntosLocal, $puntosVisitante, $esDefault, $idTorneo);

    // Verificar si se insertó correctamente el marcador
    if (!$resultadoMarcador) {
        $_SESSION['error'] = "Hubo un error al guardar el marcador del partido.";
        header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
        exit();
    }

    // Registrar estadísticas de los jugadores
    foreach ($playersLocal as $jugador) {
        $puntos = $esDefault ? 0 : ($_POST['jugadores'][$jugador['idJugador']]['puntos'] ?? 0);
        $faltas = $esDefault ? 0 : ($_POST['jugadores'][$jugador['idJugador']]['faltas'] ?? 0);
        $tirosTres = $esDefault ? 0 : ($_POST['jugadores'][$jugador['idJugador']]['tirosTres'] ?? 0);
        $resultadoJugadorLocal = $playersController->insertPlayerScore($idPartido, $jugador['idJugador'], $puntos, $faltas, $tirosTres);

        if (!$resultadoJugadorLocal) {
            $_SESSION['error'] = "Hubo un error al guardar las estadísticas del jugador local.";
            header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
            exit();
        }
    }

    foreach ($playersVisitante as $jugador) {
        $puntos = $esDefault ? 0 : ($_POST['jugadores'][$jugador['idJugador']]['puntos'] ?? 0);
        $faltas = $esDefault ? 0 : ($_POST['jugadores'][$jugador['idJugador']]['faltas'] ?? 0);
        $tirosTres = $esDefault ? 0 : ($_POST['jugadores'][$jugador['idJugador']]['tirosTres'] ?? 0);
        $resultadoJugadorVisitante = $playersController->insertPlayerScore($idPartido, $jugador['idJugador'], $puntos, $faltas, $tirosTres);

        if (!$resultadoJugadorVisitante) {
            $_SESSION['error'] = "Hubo un error al guardar las estadísticas del jugador visitante.";
            header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
            exit();
        }
    }

    // Si todo fue exitoso
    $_SESSION['message'] = "Resultados guardados correctamente.";
    header("Location: matchesDay.php?idTorneo=" . $idTorneo . "&idJornada=" . $idJornada);
    exit();
}
?>


<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="text-center mb-4">
            <i class="fas fa-clipboard-list"></i> Captura de Resultados
        </h2>
        <a href="matchesDay.php?idTorneo=<?= $idTorneo ?>&idJornada=<?= $idJornada?>" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Formulario de Captura de Resultados -->
    <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>" class="card shadow-sm p-4" style="max-width: 800px; margin: 0 auto;">
        <div class="row">
            <!-- Marcador Local -->
            <div class="col-md-6 mb-3">
                <label for="marcadorLocal" class="form-label">
                    <i class="fas fa-trophy"></i> Marcador Local:
                </label>
                <input type="number" name="marcadorLocal" id="marcadorLocal" class="form-control" value="0">
            </div>
            <!-- Marcador Visitante -->
            <div class="col-md-6 mb-3">
                <label for="marcadorVisitante" class="form-label">
                    <i class="fas fa-trophy"></i> Marcador Visitante:
                </label>
                <input type="number" name="marcadorVisitante" id="marcadorVisitante" class="form-control" value="0">
            </div>
        </div>

        <!-- Indicador de Ganador por Default -->
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="esDefault" name="esDefault">
            <label class="form-check-label" for="esDefault">
                Partido ganado por default
            </label>
        </div>

        <!-- Selector de equipo ganador -->
        <div class="mb-3">
            <label for="equipoDefault" class="form-label">Equipo ganador</label>
            <select class="form-select" id="equipoDefault" name="equipoDefault">
                <option value="" selected>Seleccione...</option>
                <option value="local">Equipo Local</option>
                <option value="visitante">Equipo Visitante</option>
            </select>
        </div>

        <!-- Detalles de los Jugadores de los Equipos -->
        <?php 
        // Obtener el equipo local
        $equipoLocal = $teamsController->getTeamById($idEquipoLocal); 
        ?>

        <h5><?php echo $equipoLocal['nombre']; ?></h5>
        <?php if (empty($playersLocal)): ?>
            <p>No hay jugadores disponibles para este equipo.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($playersLocal as $jugador): ?>
                    <div class="col-md-6 mb-3">
                        <label for="jugador_<?php echo $jugador['idJugador']; ?>" class="form-label">
                            <?php echo $jugador['nombre']; ?>
                        </label>
                        <div class="form">
                            <!-- Puntos -->
                            <input type="number" name="jugadores[<?php echo $jugador['idJugador']; ?>][puntos]" class="form-control mb-2" placeholder="Puntos" value="0">
                            
                            <!-- Faltas -->
                            <input type="number" name="jugadores[<?php echo $jugador['idJugador']; ?>][faltas]" class="form-control mb-2"  placeholder="Faltas" value="0">
                            
                            <!-- Tiros de 3 -->
                            <input type="number" name="jugadores[<?php echo $jugador['idJugador']; ?>][tirosTres]" class="form-control mb-2" placeholder="Tiros de 3" value="0">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php 
        // Obtener el equipo visitante
        $equipoVisitante = $teamsController->getTeamById($idEquipoVisitante);
        ?>

        <h5><?php echo $equipoVisitante['nombre']; ?></h5>
        <?php if (empty($playersVisitante)): ?>
            <p>No hay jugadores disponibles para este equipo.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($playersVisitante as $jugador): ?>
                    <div class="col-md-6 mb-3">
                        <label for="jugador_<?php echo $jugador['idJugador']; ?>" class="form-label">
                            <?php echo $jugador['nombre']; ?>
                        </label>
                        <div class="form">
                            <!-- Puntos -->
                            <input type="number" name="jugadores[<?php echo $jugador['idJugador']; ?>][puntos]" class="form-control mb-2" placeholder="Puntos" value="0">
                            
                            <!-- Faltas -->
                            <input type="number" name="jugadores[<?php echo $jugador['idJugador']; ?>][faltas]" class="form-control mb-2" placeholder="Faltas" value="0">
                            
                            <!-- Tiros de 3 -->
                            <input type="number" name="jugadores[<?php echo $jugador['idJugador']; ?>][tirosTres]" class="form-control mb-2" placeholder="Tiros de 3" value="0">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Botón Guardar -->
        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-save"></i> Guardar Resultados
            </button>
        </div>
    </form>


</div>

<?php
include_once('./template/footer.php');
?>
