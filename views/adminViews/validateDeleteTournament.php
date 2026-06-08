<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * 
 * Este script maneja la eliminación de un torneo, incluyendo la eliminación de
 * los logos asociados al torneo de la base de datos y del sistema de archivos.
 */

// Iniciar la sesión
session_start();

/**
 * Verifica si el usuario es administrador.
 * Si no se encuentra la variable de sesión 'Administrador', 
 * se redirige al usuario a la página de inicio de sesión.
 */
if (!isset($_SESSION['Administrador'])) {
    header('Location: ../login.php');
    exit();
}

// Incluir el controlador de torneos
require_once('../../controllers/tournamentsController.php');

// Crear una instancia del controlador de torneos
$controller = new TournamentsController();

// Obtener el ID del torneo desde la solicitud POST y asegurarse de que sea un entero
$idTorneo = intval($_POST['id']); // Asegurar que sea un entero

/**
 * Maneja la solicitud POST para eliminar un torneo.
 * 
 * Si se recibe una solicitud POST con la acción 'deleteTournament', se procede
 * a eliminar los logos del torneo y luego se elimina el torneo de la base de datos.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'deleteTournament') {
    // Obtener los logos actuales del torneo (de la base de datos)
    $currentLogos = $controller->getTournamentSponsorLogos($idTorneo);
    $currentLogo = $controller->getTournamentLogo($idTorneo);

    if (!empty($currentLogos)) {
        // Dividir la cadena de rutas usando la coma como delimitador
        $logosArray = explode(',', $currentLogos);

        // Iterar sobre cada ruta de imagen separada por coma
        foreach ($logosArray as $logo) {
            // Limpiar posibles espacios extra al inicio y al final de la cadena
            $logo = trim($logo);

            // Verificar si el archivo existe
            if (file_exists($logo)) {
                // Cambiar los permisos del archivo a 777 para asegurarse de que se pueda eliminar
                chmod($logo, 0777);

                // Eliminar el archivo del logo de patrocinador
                unlink($logo); 
            }
        }
    }

    // Verificar si hay un logo actual y si el archivo existe
    if ($currentLogo && file_exists($currentLogo)) {
        // Cambiar los permisos del archivo a 777 para asegurarse de que se pueda eliminar
        chmod($currentLogo, 0777);

        // Eliminar el archivo del logo del torneo
        unlink($currentLogo);
    }

    // Eliminar el torneo de la base de datos
    $controller->deleteTournament($idTorneo);
}
?>