<?php
// Iniciar la sesión
session_start();

// Incluir el modelo de equipos
require_once('../../models/teamModel.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'addTeam') {
    // Obtener los datos del torneo, grupo y nombre del equipo desde el formulario
    $idTorneo = $_POST['idTorneo'] ?? null;
    $idGrupo = $_POST['idGrupo'] ?? null;
    $nombreEquipo = $_POST['nombreEquipo'] ?? null;

    // Verificar que se hayan proporcionado todos los datos necesarios
    if ($idTorneo && $idGrupo && $nombreEquipo) {
        // Crear una instancia del modelo de equipos
        $teamModel = new TeamModel();

        // Guardar en la tabla equipos
        if ($teamModel->addTeamToTournament($idTorneo, $idGrupo, $nombreEquipo)) {
            $_SESSION['success'] = "Equipo agregado correctamente."; // Mensaje de éxito
        } else {
            $_SESSION['error'] = "Error al agregar el equipo."; // Mensaje de error
        }
    } else {
        $_SESSION['error'] = "Por favor, complete todos los campos."; // Mensaje de error si faltan datos
    }

    // Redirigir a la página de grupos con el ID del torneo
    header("Location: groups.php?idTorneo=$idTorneo");
    exit(); // Terminar el script
}
?>
