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

// Conexión a la base de datos
include_once '../../config/DataBase.php';
$db = new DataBase();
$conn = $db->connect();

/**
 * Obtiene el ID del torneo desde la URL o la sesión.
 * 
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? $_SESSION['idTorneo'] ?? null;

/**
 * Consulta para obtener los partidos asociados al torneo.
 */
$queryPartidos = "SELECT idPartido, tipoJuego FROM partidos WHERE idTorneo = :idTorneo";
$stmt = $conn->prepare($queryPartidos);
$stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
$stmt->execute();
$partidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

/**
 * Consulta para obtener los equipos asociados al torneo.
 */
$equipoQuery = "SELECT idEquipo, nombre FROM equipos WHERE idTorneo = :idTorneo";
$stmt = $conn->prepare($equipoQuery);
$stmt->bindParam(':idTorneo', $idTorneo, PDO::PARAM_INT);
$stmt->execute();
$equipos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Verifica si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $partidoSeleccionado = $_POST['partido'] ?? null;
    $idEquipoLocal = $_POST['idEquipoLocal'] ?? null;
    $idEquipoVisitante = $_POST['idEquipoVisitante'] ?? null;

    // Obtiene los puntos de los equipos, asegurando que sean numéricos
    $puntoslocal = isset($_POST['puntoslocal']) && is_numeric($_POST['puntoslocal']) ? $_POST['puntoslocal'] : 0;
    $puntosvisitantes = isset($_POST['puntosvisitantes']) && is_numeric($_POST['puntosvisitantes']) ? $_POST['puntosvisitantes'] : 0;

    // Verifica si el partido es ganado por default
    $esDefaultLocal = isset($_POST['esDefaultLocal']) ? 1 : 0;
    $esDefaultVisitante = isset($_POST['esDefaultVisitante']) ? 1 : 0;

    if ($esDefaultLocal) {
        $puntoslocal = 20;
        $puntosvisitantes = 0;
    } elseif ($esDefaultVisitante) {
        $puntoslocal = 0;
        $puntosvisitantes = 20;
    }

    // Verifica que el ID del torneo no sea nulo antes de insertar el resultado
    if ($idTorneo !== null) {
        // Inserta el resultado en la tabla juegos
        $insertJuego = "INSERT INTO juegos (idEquipoLocal, idEquipoVisitante, puntoslocal, puntosvisitantes, esDefault, idTorneo, idPartido) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertJuego);
        $stmt->execute([$idEquipoLocal, $idEquipoVisitante, $puntoslocal, $puntosvisitantes, max($esDefaultLocal, $esDefaultVisitante), $idTorneo, $partidoSeleccionado]);

        // Actualiza los puntos del equipo local
        if ($idEquipoLocal !== null) {
            $updateEquipoLocal = "UPDATE equipos SET puntos = puntos + ? WHERE idEquipo = ?";
            $stmt = $conn->prepare($updateEquipoLocal);
            $stmt->execute([$puntoslocal, $idEquipoLocal]);
        }

        // Actualiza los puntos del equipo visitante
        if ($idEquipoVisitante !== null) {
            $updateEquipoVisitante = "UPDATE equipos SET puntos = puntos + ? WHERE idEquipo = ?";
            $stmt = $conn->prepare($updateEquipoVisitante);
            $stmt->execute([$puntosvisitantes, $idEquipoVisitante]);
        }

        // Mensaje de éxito antes de redirigir
        $_SESSION['message'] = "Resultados guardados correctamente.";
        header("Location: results.php?idTorneo=$idTorneo");
        exit();
    } else {
        die('Error: idTorneo no puede ser nulo');
    }
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="text-center mb-4">
            <i class="fas fa-clipboard-list"></i> Captura de Resultados
        </h2>
        <a href="results.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>" class="card shadow-sm p-4" style="max-width: 900px; margin: 0 auto;">
        
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="partido" class="form-label">
                    <i class="fas fa-gamepad"></i> Seleccionar Partido:
                </label>
                <select name="partido" id="partido" class="form-select">
                    <option value="">-- Seleccionar Partido --</option>
                    <?php foreach ($partidos as $partido): ?>
                        <option value="<?php echo $partido['idPartido']; ?>" <?= isset($_POST['partido']) && $_POST['partido'] == $partido['idPartido'] ? 'selected' : '' ?>>
                            <?php echo $partido['tipoJuego']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <?php if (!empty($equipos)): ?>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="equipoLocal" class="form-label">
                    <i class="fas fa-home"></i> Equipo Local:
                </label>
                <select name="idEquipoLocal" id="equipoLocal" class="form-select" required>
                    <option value="">-- Seleccionar --</option>
                    <?php foreach ($equipos as $equipo): ?>
                        <option value="<?php echo $equipo['idEquipo']; ?>" <?= isset($_POST['idEquipoLocal']) && $_POST['idEquipoLocal'] == $equipo['idEquipo'] ? 'selected' : '' ?>>
                            <?php echo $equipo['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="equipoVisitante" class="form-label">
                    <i class="fas fa-users"></i> Equipo Visitante:
                </label>
                <select name="idEquipoVisitante" id="equipoVisitante" class="form-select" required>
                    <option value="">-- Seleccionar --</option>
                    <?php foreach ($equipos as $equipo): ?>
                        <option value="<?php echo $equipo['idEquipo']; ?>" <?= isset($_POST['idEquipoVisitante']) && $_POST['idEquipoVisitante'] == $equipo['idEquipo'] ? 'selected' : '' ?>>
                            <?php echo $equipo['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <h4 class="mb-4 text-primary">
            <i class="fas fa-basketball-ball"></i> Marcador del Juego
        </h4>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="puntoslocal" class="form-label">
                    <i class="fas fa-star"></i> Puntos Equipo Local:
                </label>
                <input type="number" name="puntoslocal" id="puntoslocal" class="form-control" required>
                <div class="form-check mt-2">
                    <input type="checkbox" name="esDefaultLocal" id="esDefaultLocal" class="form-check-input">
                    <label for="esDefaultLocal" class="form-check-label">
                        <i class="fas fa-flag"></i> ¿Ganado por default para equipo local?
                    </label>
                </div>
            </div>
            <div class="col-md-6">
                <label for="puntosvisitantes" class="form-label">
                    <i class="fas fa-star"></i> Puntos Equipo Visitante:
                </label>
                <input type="number" name="puntosvisitantes" id="puntosvisitantes" class="form-control" required>
                <div class="form-check mt-2">
                    <input type="checkbox" name="esDefaultVisitante" id="esDefaultVisitante" class="form-check-input">
                    <label for="esDefaultVisitante" class="form-check-label">
                        <i class="fas fa-flag"></i> ¿Ganado por default para equipo visitante?
                    </label>
                </div>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Guardar Resultados
            </button>
        </div>
        <?php endif; ?>
    </form>
</div>

<?php 
include_once('./template/footer.php'); 
?>


