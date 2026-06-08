<?php
session_start();


/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

// Configuración para mostrar errores durante el desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once('./template/header.php');
require_once('../../controllers/tournamentsController.php');
require_once('../../controllers/groupsController.php');
require_once('../../controllers/teamsController.php');

// Obtener el ID del torneo desde la URL
$idTorneo = isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo']) ? $_GET['idTorneo'] : 0;

// Crear una instancia del controlador de torneos y validar si el torneo existe
$tournamentsController = new TournamentsController();
$tournament = $tournamentsController->getTournamentById($idTorneo);
if (!$tournament) {
    header('Location: results.php');
    exit;
}

// Crear una instancia del controlador de grupos y obtener las categorías del torneo
$groupsController = new GroupsController();
$categories = $groupsController->getCategoriesByTournament($idTorneo);

// Filtrar los standings por la categoría seleccionada
$selectedCategory = isset($_POST['category']) ? $_POST['category'] : null;
$standings = [];


// Realizar una solicitud HTTP a la API para obtener los standings
if ($selectedCategory) {
    // URL de la API para obtener los standings
    $apiUrl = "/FINAL/API/getTournamentStandings.php?idTorneo=" . urlencode($idTorneo);
    
    // Realizar la solicitud HTTP a la API
    $standingsJson = file_get_contents($apiUrl);
    
    // Decodificar la respuesta JSON
    $standings = json_decode($standingsJson, true);
    
}

$teamsController = new TeamsController();
$equipos = $teamsController->getTeamsByCategoryAndTournament($idTorneo, $selectedCategory);

?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Historial del Torneo: <?= htmlspecialchars($tournament['nombre']); ?></h2>
        <a href="results.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Filtro por categoría -->
    <form method="post" action="" class="mb-4">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <label for="category" class="form-label fw-bold">Seleccionar Categoría:</label>
                <select name="category" id="category" class="form-select">
                    <option value="">-- Selecciona una categoría --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category['categoria']); ?>" <?= $selectedCategory == $category['categoria'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($category['categoria']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </div>
    </form>

    <!-- Tabla de standings por categoría -->
    <div class="table-responsive mt-4">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Equipo</th>
                    <th>Partidos Ganados</th>
                    <th>Partidos Perdidos</th>
                    <th>Partidos Perdidos Default</th>
                    <th>Puntos a Favor</th>
                    <th>Puntos en Contra</th>
                    <th>Diferencia de puntos</th>
                    <th>Puntos</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($standings) && !empty($equipos)): ?>
                    <?php 
                    // Crear un array con los IDs de los equipos permitidos
                    $equiposPermitidos = array_column($equipos, 'idEquipo');
                    
                    // Filtrar standings para incluir solo los equipos de la categoría seleccionada
                    $filteredStandings = array_filter($standings, function($standing) use ($equiposPermitidos) {
                        return in_array($standing['idEquipo'], $equiposPermitidos);
                    });
                    ?>
                    <?php if (!empty($filteredStandings)): ?>
                        <?php foreach ($filteredStandings as $index => $standing): ?>
                            <?php $rowClass = $standing['juegosJugados'] == 0 ? 'table-danger' : ''; ?>
                            <tr class="<?= $rowClass; ?>">
                                <td><?= $index + 1; ?></td>
                                <td><?= htmlspecialchars($standing['nombreEquipo']); ?></td>
                                <td><?= htmlspecialchars($standing['partidosGanados']); ?></td>
                                <td><?= htmlspecialchars($standing['partidosPerdidos']); ?></td>
                                <td><?= htmlspecialchars($standing['partidosDefault']); ?></td>
                                <td><?= htmlspecialchars($standing['puntosFavor']); ?></td>
                                <td><?= htmlspecialchars($standing['puntosContra']); ?></td>
                                <td><?= htmlspecialchars($standing['diferenciaPuntos']); ?></td>
                                <td><?= htmlspecialchars($standing['puntaje']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">No hay standings disponibles para esta categoría.</td>
                        </tr>
                    <?php endif; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">
                            <?php if ($selectedCategory): ?>
                                No hay standings disponibles para esta categoría.
                            <?php else: ?>
                                Selecciona una categoría para mostrar los standings.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once('./template/footer.php'); ?>
