<?php
// Iniciar la sesión
session_start();

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Incluir el controlador de torneos
require_once('../controllers/tournamentsController.php');

// Obtener el ID del torneo desde la URL, validando que sea un número entero
$idTorneo = isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo']) ? $_GET['idTorneo'] : null;

// Verificar si el ID del torneo es nulo
if (!$idTorneo) {
    // Redirigir a la lista de torneos si el ID no es válido
    header('Location: tournamentsList.php');
    exit();
}

// Crear una instancia del controlador de torneos
$tournamentController = new TournamentsController();

// Obtener los detalles del torneo
$tournament = $tournamentController->getTournamentById($idTorneo);

// Verificar si se encontraron los detalles del torneo
if (!$tournament) {
    // Redirigir a la lista de torneos si no se encuentra el torneo
    header('Location: tournamentsList.php');
    exit();
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <a href="consultTournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Información del Torneo -->
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header text-center">
            <h1 class="text-primary"><i class="fas fa-trophy"></i> <?= htmlspecialchars($tournament['nombre']); ?></h1>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Logotipo del Torneo -->
                <div class="col-md-4 text-center">
                    <img src="<?= htmlspecialchars('adminViews/' . $tournament['logo_torneo']); ?>" alt="Logo del Torneo" class="img-fluid rounded-circle mb-3" style="max-width: 200px;">
                </div>

                <!-- Información Principal -->
                <div class="col-md-8">
                    <p><strong>Organizador:</strong> <?= htmlspecialchars($tournament['organizador']); ?></p>
                    <p><strong>Sede:</strong> <?= htmlspecialchars($tournament['sede']); ?></p>
                    <p><strong>Patrocinadores:</strong> <?= htmlspecialchars($tournament['patrocinadores']); ?></p>
                    <div>
                        <strong>Logos de Patrocinadores:</strong>
                        <?php
                        // Verificar si logos_patrocinadores es una cadena o un array
                        if (is_string($tournament['logos_patrocinadores'])) {
                            $logos = explode(',', $tournament['logos_patrocinadores']);
                        } elseif (is_array($tournament['logos_patrocinadores'])) {
                            $logos = $tournament['logos_patrocinadores'];
                        } else {
                            $logos = []; // En caso de que sea nulo u otro tipo
                        }

                        foreach ($logos as $logo): ?>
                            <img src="<?= htmlspecialchars('adminViews/' . trim($logo)); ?>" alt="Patrocinador" class="img-fluid rounded" style="max-width: 50px; margin-right: 35px;">
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>

            <!-- Premios -->
            <div class="mt-4">
                <h3 class="text-success"><i class="fas fa-gift"></i> Premios</h3>
                <ul class="list-group">
                    <li class="list-group-item"><strong>Primer Lugar:</strong> <?= htmlspecialchars($tournament['premio_1']); ?></li>
                    <li class="list-group-item"><strong>Segundo Lugar:</strong> <?= htmlspecialchars($tournament['premio_2']); ?></li>
                    <li class="list-group-item"><strong>Tercer Lugar:</strong> <?= htmlspecialchars($tournament['premio_3']); ?></li>
                    <?php if (!empty($tournament['otro_premio'])): ?>
                        <li class="list-group-item"><strong>Otros:</strong> <?= htmlspecialchars($tournament['otro_premio']); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="card-footer text-center">
            <p class="text-muted">Organizado por <strong><?= htmlspecialchars($tournament['usuario_organizador']); ?></strong></p>
        </div>
    </div>
</div>

<?php include_once('./template/footer.php'); ?>
