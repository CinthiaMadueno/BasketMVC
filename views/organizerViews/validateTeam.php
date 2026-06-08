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
 * Verifica si se ha enviado una solicitud POST.
 * Si se ha enviado, se procesa la acción correspondiente (agregar o actualizar un equipo).
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;

    // Verificar si estamos editando o agregando un equipo
    $idEquipo = $_POST['idEquipo'] ?? null;  // Si existe un ID de equipo, es una edición
    $idTorneo = $_POST['idTorneo'];

    switch ($action) {
        case 'addTeam':
            // Obtener los datos del formulario para agregar un nuevo equipo
            $data = [
                'nombre' => $_POST['nombre'],
                'capitan' => $_POST['capitan'],
                'email' => $_POST['email'],
                'telefono' => $_POST['telefono'],
                'logotipo' => $_FILES['logotipo']['name'],
                'idGrupo' => $_POST['idGrupo'],
            ];

            // Ruta para guardar las imágenes en la carpeta uploads
            $targetDir = './uploads/teams/';
            
            // Crear la carpeta si no existe
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            // Definir la ruta completa donde se guardará la imagen
            $targetFile = $targetDir . basename($data['logotipo']);
            
            // Subir archivo de logotipo
            if (move_uploaded_file($_FILES['logotipo']['tmp_name'], $targetFile)) {
                $data['logotipo'] = $targetFile;  // Asignar la ruta completa de la imagen
                if ($controller->addTeam($data, $idTorneo)) {
                    $_SESSION['success'] = 'Equipo agregado con éxito.';
                } else {
                    $_SESSION['error'] = 'Error al agregar el equipo.';
                }
            } else {
                $_SESSION['error'] = 'Error al subir el archivo.';
            }

            header("Location: ../organizerViews/teams.php?idTorneo=" . $idTorneo);
            exit();

        case 'updateTeam':
            if ($idEquipo) {
                // Iniciar el arreglo de datos para actualizar el equipo
                $data = [
                    'nombre' => $_POST['nombre'],
                    'capitan' => $_POST['capitan'],
                    'email' => $_POST['email'],
                    'telefono' => $_POST['telefono'],
                    'idGrupo' => $_POST['idGrupo'],
                ];
            
                // Verificar si se ha subido un nuevo logotipo
                if (!empty($_FILES['logotipo']['name'])) {
                    // Ruta para guardar las imágenes en la carpeta uploads
                    $targetDir = './uploads/teams/';
            
                    // Crear la carpeta si no existe
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
            
                    // Obtener el logotipo actual del equipo antes de actualizar
                    $currentLogo = $controller->getTeamLogo($idEquipo); // Asegúrate de tener este método en tu controlador
            
                    // Verificar si hay un logotipo actual y si el archivo existe
                    if ($currentLogo && file_exists($currentLogo)) {
                        // Eliminar el archivo anterior
                        unlink($currentLogo);
                    }
            
                    // Definir la ruta completa donde se guardará la nueva imagen
                    $targetFile = $targetDir . basename($_FILES['logotipo']['name']);
            
                    if (move_uploaded_file($_FILES['logotipo']['tmp_name'], $targetFile)) {
                        $data['logotipo'] = $targetFile; // Asignar la ruta completa de la imagen
                    } else {
                        $_SESSION['error'] = 'Error al subir el archivo.';
                        header("Location: ../organizerViews/teams.php?idTorneo=" . $idTorneo);
                        exit();
                    }
                }
            
                // Llamar al controlador para actualizar el equipo
                if ($controller->updateTeam($idEquipo, $data)) {
                    $_SESSION['success'] = 'Equipo editado con éxito.';
                } else {
                    $_SESSION['error'] = 'Error al editar el equipo.';
                }
            } else {
                $_SESSION['error'] = 'ID del equipo no proporcionado.';
            }
            
            header("Location: ../organizerViews/teams.php?idTorneo=" . $idTorneo);
            exit();
            
        default:
            $_SESSION['error'] = 'Acción no reconocida.';
            header("Location: ../organizerViews/teams.php?idTorneo=" . $idTorneo);
            exit();
    }
}
?>
