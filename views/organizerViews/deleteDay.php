<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../../controllers/daysController.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idJornadaEliminar'])) {
    $idJornada = $_POST['idJornadaEliminar'];
    $idTorneo = $_POST['idTorneo'] ?? null;

    $deleteDayController = new DaysController();

    if ($deleteDayController->deleteDay($idJornada)) {
        $_SESSION['success'] = 'Jornada eliminada con éxito.';
    } else {
        $_SESSION['error'] = 'No se pudo eliminar la jornada. Es posible que tenga dependencias o no exista.';
    }

    // Redirigir de vuelta a la página de jornadas
    header("Location: days.php?idTorneo=$idTorneo");
    exit();
}
