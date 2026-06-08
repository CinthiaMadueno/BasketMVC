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
require_once('../controllers/tournamentController.php');

/**
 * Obtiene el ID del torneo desde la URL.
 * Si no se proporciona, redirige a la página de torneos.
 * 
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = isset($_GET['idTorneo']) ? $_GET['idTorneo'] : null;

if (!$idTorneo) {
    header('Location: tournaments.php');
    exit();
}

/**
 * Crea una instancia del controlador de torneos.
 * Obtiene el informe general del torneo especificado.
 * 
 * @var TournamentController $tournamentController Controlador para gestionar torneos.
 * @var array $informe Informe general del torneo obtenido.
 */
$tournamentController = new TournamentController();
$informe = $tournamentController->getInformeGeneral($idTorneo); // Obtén informe general
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Informe General del Torneo</h1>
    <a href="tournaments.php" class="btn btn-secondary mb-4">Volver a Torneos</a>

    <!-- Muestra resumen -->
    <div>
        <h3>Resumen del Torneo</h3>
        <p><strong>Juegos Jugados:</strong> <?= $informe['juegosJugados'] ?></p>
        <p><strong>Máximos Anotadores:</strong> <?= $informe['maximosAnotadores'] ?></p>
        <!-- Agregar más datos -->
    </div>
</div>

<?php include_once('./template/footer.php'); ?>
