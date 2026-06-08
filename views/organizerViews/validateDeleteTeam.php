<?php
session_start();

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

require_once('../../controllers/teamsController.php');

/**
 * Crea una instancia del controlador de equipos.
 * 
 * @var TeamsController $controller Controlador para gestionar equipos.
 */
$controller = new TeamsController();

/**
 * Verifica si se ha enviado una solicitud POST para eliminar un equipo.
 * 
 * Si se recibe la acción 'deleteTeam', se procede a eliminar el equipo correspondiente.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'deleteTeam') {
    $idEquipo = intval($_POST['idEquipo']); // Asegurar que sea un entero
    $idTorneo = intval($_POST['idTorneo']); // Asegurar que sea un entero

    // Obtener el logotipo actual del equipo
    $logotipo = $controller->getTeamLogo($idEquipo);

    // Verificar si hay un logotipo asociado al equipo y si el archivo existe
    if ($logotipo && file_exists($logotipo)) {
        // Cambiar los permisos del archivo a 777 para asegurarse de que se pueda eliminar
        chmod($logotipo, 0777);

        // Eliminar el logotipo del equipo
        unlink($logotipo);
    }

    // Eliminar el equipo
    if ($controller->deleteTeam($idEquipo, $idTorneo)) {
        $_SESSION['success'] = "Equipo eliminado con éxito.";
    } else {
        $_SESSION['error'] = "Error al eliminar el equipo.";
    }

    // Redirigir a la página de equipos del torneo
    header('Location: ../organizerViews/teams.php?idTorneo=' . htmlspecialchars($idTorneo));
    exit();
}
?>