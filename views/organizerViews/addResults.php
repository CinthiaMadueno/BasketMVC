<?php
session_start();
include_once('./template/header.php');
require_once('../../controllers/daysController.php');

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

/**
 * Obtiene el ID del torneo desde la URL.
 * Si no se proporciona, redirige a la página de torneos.
 */
$idTorneo = isset($_GET['idTorneo']) ? $_GET['idTorneo'] : null;

if (!$idTorneo) {
    header('Location: tournaments.php');
    exit();
}

// Crear una instancia del controlador de jornadas
$daysController = new DaysController();

/**
 * Obtiene las jornadas del torneo especificado.
 * @var array $jornadas Lista de jornadas obtenidas del controlador.
 */
$jornadas = $daysController->showDays($idTorneo); // Obtén las jornadas
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h1 class="text-center mb-4">Jornadas del Torneo</h1>
        <a href="tournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver 
        </a>
    </div>

    <table class="table table-striped">
        <thead class="text-center">
            <tr>
                <th>Nombre</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jornadas as $jornada): ?>
                <tr class="text-center">
                    <td><?= $jornada['nombre'] ?></td>
                    <td><?= $jornada['fecha'] ?></td>
                    <td>
                        <a href="matchesDay.php?idTorneo=<?= $idTorneo ?>&idJornada=<?= $jornada['idJornada'] ?>" class="btn btn-info btn-sm">Ver Juegos</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once('./template/footer.php'); ?>