<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * 
 * Este script maneja la actualización de un torneo, validando los datos del formulario,
 * subiendo archivos de imagen y guardando la información actualizada en la base de datos.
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

// Incluir controladores necesarios
require_once('../../controllers/tournamentsController.php');
require_once('../../controllers/usersController.php');

// Crear instancias de los controladores
$controller = new TournamentsController();
$credenciales = new UsersController();

/**
 * Maneja la solicitud POST para actualizar un torneo.
 * 
 * Valida los campos del formulario, maneja la subida de archivos de imagen,
 * y actualiza la información del torneo en la base de datos.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $id = $_POST['id'] ?? null;

    // Validar campos obligatorios
    if (empty($_POST['nombre'])) {
        $errors[] = "El nombre del torneo es obligatorio.";
    }
    if (empty($_POST['patrocinadores'])) {
        $errors[] = "Los patrocinadores son obligatorios.";
    } else {
        // Validar que no haya más de 3 patrocinadores separados por comas
        $patrocinadores = $_POST['patrocinadores'];
        $patrocinadoresArray = explode(',', $patrocinadores); // Dividir por comas
    
        if (count($patrocinadoresArray) > 3) {
            $errors[] = "Solo puedes ingresar un máximo de 3 patrocinadores.";
        }
    }
    if (empty($_POST['organizador'])) {
        $errors[] = "El organizador es obligatorio.";
    }
    if (empty($_POST['sede'])) {
        $errors[] = "La sede es obligatoria.";
    }
    if (empty($_POST['premio1']) || empty($_POST['premio2']) || empty($_POST['premio3']) || empty($_POST['otroPremio'])) {
        $errors[] = "Todos los premios deben ser completados.";
    }

    // Validar usuario y contraseña del organizador
    $usuarioOrganizador = $_POST['usuarioOrganizador'] ?? null;
    $contraseñaOrganizador = $_POST['contraseñaOrganizador'] ?? null;
    $organizadorNombre = $_POST['organizador'] ?? null;

    if (empty($usuarioOrganizador)) {
        $errors[] = "El usuario del organizador es obligatorio.";
    } else {
        // Obtener los datos del usuario
        $user = $credenciales->getUserByUsername($usuarioOrganizador);
        if (!$user) {
            $errors[] = "El usuario del organizador no existe.";
        } elseif ($user['nombre'] !== $organizadorNombre) {
            $errors[] = "El nombre del organizador no corresponde con el usuario.";
        }
    }

    // Manejo de archivos y validación
    $validImageTypes = ['image/jpeg', 'image/png', 'image/gif'];

    // Directorios para guardar los archivos
    $targetDirTorneo = './uploads/logoTorneo/';
    $targetDirPatrocinadores = './uploads/logosPatrocinadores/';

    // Crear los directorios si no existen
    if (!is_dir($targetDirTorneo)) {
        mkdir($targetDirTorneo, 0777, true);
    }
    if (!is_dir($targetDirPatrocinadores)) {
        mkdir($targetDirPatrocinadores, 0777, true);
    }

    // Subida de logos de patrocinadores
    $logoPatrocinadores = $_FILES['logoPatrocinadores'] ?? null;
    if ($logoPatrocinadores && !empty($logoPatrocinadores['name'][0])) {
        $uploadedLogos = []; // Array para almacenar las rutas de los logos de patrocinadores

        // Obtener los logos actuales del torneo (de la base de datos)
        $currentLogos = $controller->getTournamentSponsorLogos($id);

        if (!empty($currentLogos)) {
            // Dividir la cadena de rutas usando la coma como delimitador
            $logosArray = explode(',', $currentLogos);
        
            // Iterar sobre cada ruta de imagen separada por coma
            foreach ($logosArray as $logo) {
                // Limpiar posibles espacios extra al inicio y al final de la cadena
                $logo = trim($logo);
        
                // Verificar si el archivo existe y eliminarlo
                if (file_exists($logo)) {
                    unlink($logo); // Eliminar archivo del logo de patrocinador
                }
            }
        }

        // Validar que no haya más de 3 archivos
        if (count($logoPatrocinadores['name']) > 3) {
            $errors[] = "No puedes subir más de 3 logos de patrocinadores.";
        }

        // Procesar los archivos
        foreach ($logoPatrocinadores['name'] as $index => $logoName) {
            if ($logoPatrocinadores['error'][$index] === UPLOAD_ERR_OK) {
                $logoTmpName = $logoPatrocinadores['tmp_name'][$index];
                $logoType = $logoPatrocinadores['type'][$index];

                // Validar tipo de imagen
                if (!in_array($logoType, $validImageTypes)) {
                    $errors[] = "El archivo {$logoName} no es una imagen válida (solo se permiten JPEG, PNG o GIF).";
                    continue;
                }

                // Crear nombre único para el archivo
                $logoPath = $targetDirPatrocinadores . basename($logoName);
                if (!move_uploaded_file($logoTmpName, $logoPath)) {
                    $errors[] = "Error al subir el archivo {$logoName}.";
                } else {
                    // Almacenar la ruta del logo para guardarlo en la base de datos
                    $uploadedLogos[] = $logoPath;
                }
            } else {
                $errors[] = "Error al subir el archivo {$logoName}.";
            }
        }
    }

    // Si se han subido nuevos logos de patrocinadores, actualizamos la base de datos con las nuevas rutas
    $logosPatrocinadoresData = !empty($uploadedLogos) ? implode(',', $uploadedLogos) : null;

    // Subida del logo del torneo (solo si se sube una nueva imagen)
    $logoTorneo = $_FILES['logoTorneo'] ?? null;
    $tournamentLogoPath = null;

    if ($logoTorneo && !empty($logoTorneo['name']) && $logoTorneo['error'] === UPLOAD_ERR_OK) {
        // Obtener el logo actual del torneo antes de la actualización
        $currentLogo = $controller->getTournamentLogo($id); // Asegúrate de tener este método en tu controlador

        // Verificar si hay un logo actual y si el archivo existe
        if ($currentLogo && file_exists($currentLogo)) {
            // Eliminar el archivo anterior
            unlink($currentLogo);
        }

        $logoTmpName = $logoTorneo['tmp_name'];
        $logoType = $logoTorneo['type'];

        // Validar tipo de imagen
        if (!in_array($logoType, $validImageTypes)) {
            $errors[] = "El logo del torneo no es una imagen válida (solo se permiten JPEG, PNG o GIF).";
        } else {
            // Crear nombre único para el archivo
            $logoPath = $targetDirTorneo . basename($logoTorneo['name']);
            if (!move_uploaded_file($logoTmpName, $logoPath)) {
                $errors[] = "Error al subir el logo del torneo.";
            } else {
                $tournamentLogoPath = $logoPath; // Guardar la ruta del logo
            }
        }
    }

    // Validación de errores
    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        header('Location: editTournament.php?id=' . $id);
        exit();
    }

    // Preparar los datos para la actualización
    $tournamentData = [
        'nombre' => $_POST['nombre'],
        'patrocinadores' => $_POST['patrocinadores'],
        'organizador' => $_POST['organizador'],
        'sede' => $_POST['sede'],
        'premio1' => $_POST['premio1'],
        'premio2' => $_POST['premio2'],
        'premio3' => $_POST['premio3'],
        'otroPremio' => $_POST['otroPremio'],
        'usuarioOrganizador' => $usuarioOrganizador,
    ];

    // Si se subió un nuevo logo del torneo, agregarlo al arreglo
    if (!empty($tournamentLogoPath)) {
        $tournamentData['logoTorneo'] = $tournamentLogoPath;
    }

    // Si se subieron nuevos logos de patrocinadores, agregarlos al arreglo
    if (!empty($uploadedLogos)) {
        $tournamentData['logosPatrocinadores'] = implode(',', $uploadedLogos);
    }

    // Si se proporcionó una nueva contraseña, agregarla encriptada al arreglo
    if (!empty($contraseñaOrganizador)) {
        $contraseñaOrganizador = password_hash($contraseñaOrganizador, PASSWORD_BCRYPT);
        $tournamentData['contraseñaOrganizador'] = $contraseñaOrganizador;
    }

    // Actualizar torneo
    $controller->updateTournament($id, $tournamentData);
    $_SESSION['success'] = "Torneo actualizado con éxito.";
    header('Location: tournaments.php');
    exit();
}
?>