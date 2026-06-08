<?php
// addPlayerResult.php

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
 * Obtiene el ID del torneo desde la URL.
 * Si no se proporciona, se asigna null.
 * 
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? null;

/**
 * Consulta para obtener la lista de equipos asociados al torneo actual.
 */
$query = "SELECT idEquipo, nombre FROM equipos WHERE idTorneo = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$idTorneo]);
$equipos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Verifica si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar los datos enviados por el formulario
    $equipoLocal = $_POST['equipoLocal'];
    $equipoVisitante = $_POST['equipoVisitante'];
    $puntoslocal = $_POST['puntoslocal'];
    $puntosvisitantes = $_POST['puntosvisitantes'];
    $faltasLocal = $_POST['faltasLocal'];
    $faltasVisitante = $_POST['faltasVisitante'];
    $tirosTresLocal = $_POST['tirosTresLocal'];
    $tirosTresVisitante = $_POST['tirosTresVisitante'];
    $esDefault = isset($_POST['esDefault']) ? 1 : 0;

    // Si el partido es ganado por default
    if ($esDefault) {
        $puntoslocal = $puntoslocal > $puntosvisitantes ? 20 : 0;
        $puntosvisitantes = $puntoslocal === 0 ? 20 : 0;
    }

    // Insertar el resultado en la tabla juegos
    $insertJuego = "INSERT INTO juegos (equipoLocal, equipoVisitante, puntoslocal, puntosvisitantes, faltasLocal, faltasVisitante, tirosTresLocal, tirosTresVisitante, esDefault, idTorneo) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertJuego);
    $stmt->execute([$equipoLocal, $equipoVisitante, $puntoslocal, $puntosvisitantes, $faltasLocal, $faltasVisitante, $tirosTresLocal, $tirosTresVisitante, $esDefault, $idTorneo]);

    // Actualizar los puntos de los equipos en la tabla equipos
    // Para el equipo local
    $updateEquipoLocal = "UPDATE equipos SET puntos = puntos + ? WHERE idEquipo = ?";
    $stmt = $conn->prepare($updateEquipoLocal);
    $stmt->execute([$puntoslocal, $equipoLocal]);

    // Para el equipo visitante
    $updateEquipoVisitante = "UPDATE equipos SET puntos = puntos + ? WHERE idEquipo = ?";
    $stmt = $conn->prepare($updateEquipoVisitante);
    $stmt->execute([$puntosvisitantes, $equipoVisitante]);

    // Mensaje de éxito antes de redirigir
    $_SESSION['message'] = "Resultados guardados correctamente.";
    header("Location: results.php?idTorneo=$idTorneo");
    exit();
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

        <!-- Formulario de Captura de Resultados -->
        <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>" class="card shadow-sm p-4" style="max-width: 900px; margin: 0 auto;">
            <!-- Selección de equipos -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="equipoLocal" class="form-label">
                        <i class="fas fa-home"></i> Equipo Local:
                    </label>
                    <select name="equipoLocal" id="equipoLocal" class="form-select" required>
                        <option value="">-- Seleccionar --</option>
                        <?php foreach ($equipos as $equipo): ?>
                            <option value="<?php echo $equipo['idEquipo']; ?>">
                                <?php echo $equipo['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="equipoVisitante" class="form-label">
                        <i class="fas fa-users"></i> Equipo Visitante:
                    </label>
                    <select name="equipoVisitante" id="equipoVisitante" class="form-select" required>
                        <option value="">-- Seleccionar --</option>
                        <?php foreach ($equipos as $equipo): ?>
                            <option value="<?php echo $equipo['idEquipo']; ?>">
                                <?php echo $equipo['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Marcador -->
            <h4 class="mb-4 text-primary">
                <i class="fas fa-basketball-ball"></i> Marcador del Juego
            </h4>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="puntoslocal" class="form-label">
                        <i class="fas fa-star"></i> Puntos Equipo Local:
                    </label>
                    <input type="number" name="puntoslocal" id="puntoslocal" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="puntosvisitantes" class="form-label">
                        <i class="fas fa-star"></i> Puntos Equipo Visitante:
                    </label>
                    <input type="number" name="puntosvisitantes" id="puntosvisitantes" class="form-control" required>
                </div>
            </div>

            <!-- Faltas -->
            <h4 class="mb-4 text-primary">
                <i class="fas fa-exclamation-triangle"></i> Faltas
            </h4>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="faltasLocal" class="form-label">
                        <i class="fas fa-hand-paper"></i> Faltas Equipo Local:
                    </label>
                    <input type="number" name="faltasLocal" id="faltasLocal" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="faltasVisitante" class="form-label">
                        <i class="fas fa-hand-paper"></i> Faltas Equipo Visitante:
                    </label>
                    <input type="number" name="faltasVisitante" id="faltasVisitante" class="form-control" required>
                </div>
            </div>

            <!-- Tiros de 3 -->
            <h4 class="mb-4 text-primary">
                <i class="fas fa-bullseye"></i> Tiros de 3 Puntos
            </h4>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tirosTresLocal" class="form-label">
                        <i class="fas fa-basketball-ball"></i> Tiros de 3 Equipo Local:
                    </label>
                    <input type="number" name="tirosTresLocal" id="tirosTresLocal" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="tirosTresVisitante" class="form-label">
                        <i class="fas fa-basketball-ball"></i> Tiros de 3 Equipo Visitante:
                    </label>
                    <input type="number" name="tirosTresVisitante" id="tirosTresVisitante" class="form-control" required>
                </div>
            </div>

            <!-- Default -->
            <div class="form-check mb-3">
                <input type="checkbox" name="esDefault" id="esDefault" class="form-check-input">
                <label for="esDefault" class="form-check-label">
                    <i class="fas fa-flag"></i> ¿Ganado por default?
                </label>
            </div>

            <!-- Enviar -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Resultados
                </button>
            </div>
        </form>
    </div>

</body>
</html>

<?php 
    include_once('./template/footer.php'); 
?>

