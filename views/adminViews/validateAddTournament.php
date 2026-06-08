<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * 
 * Este script maneja la creación de un nuevo torneo, validando los datos del formulario,
 * subiendo archivos de imagen y guardando la información en la base de datos.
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
 * Maneja la solicitud POST para crear un nuevo torneo.
 * 
 * Valida los campos del formulario, verifica las credenciales del organizador,
 * maneja la subida de archivos de imagen y guarda la información del torneo
 * en la base de datos.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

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
        // Obtener usuario por nombre de usuario
        $user = $credenciales->getUserByUsername($usuarioOrganizador);
        if (!$user) {
            $errors[] = "El usuario del organizador no existe.";
        } elseif ($user['nombre'] !== $organizadorNombre) {
            $errors[] = "El nombre del organizador no corresponde con el usuario.";
        } elseif (empty($contraseñaOrganizador)) {
            $errors[] = "La contraseña del organizador es obligatoria.";
        } else {
            // Verificar las credenciales (usuario y contraseña)
            $userValid = $credenciales->validateCredentials($usuarioOrganizador, $contraseñaOrganizador);
            if (!$userValid) {
                $errors[] = "La contraseña del organizador es incorrecta.";
            }
        }
    }

    // Directorios de destino para las imágenes
    $targetDirTorneo = './uploads/logoTorneo/';
    $targetDirPatrocinadores = './uploads/logosPatrocinadores/';

    // Tipos de imagen válidos
    $validImageTypes = ['image/jpeg', 'image/png', 'image/gif'];

    // Crear directorios si no existen
    if (!is_dir($targetDirTorneo)) {
        mkdir($targetDirTorneo, 0777, true);
    }

    if (!is_dir($targetDirPatrocinadores)) {
        mkdir($targetDirPatrocinadores, 0777, true);
    }

    // Comprobar si se subieron archivos para los patrocinadores
    $logoPatrocinadores = $_FILES['logoPatrocinadores'] ?? null;
    $uploadedLogos = []; // Array para almacenar las rutas de los logos subidos

    if ($logoPatrocinadores) {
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

    // Procesar el logo del torneo
    $logoTorneo = $_FILES['logoTorneo'] ?? null;
    $tournamentLogoPath = null;

    if ($logoTorneo && $logoTorneo['error'] === UPLOAD_ERR_OK) {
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

    // Hash de la contraseña del organizador
    $contraseñaOrganizador = password_hash($contraseñaOrganizador, PASSWORD_BCRYPT);

    // Convertir el array de rutas a JSON o una cadena separada por comas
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
        'contraseñaOrganizador' => $contraseñaOrganizador,
        'logosPatrocinadores' => implode(',', $uploadedLogos),
        'logoTorneo' => $tournamentLogoPath,
    ];

    // Validación de errores
    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        header('Location: addTournament.php');
        exit();
    }

    // Guardar torneo
    $controller->addTournament($tournamentData);
    $_SESSION['success'] = "Torneo agregado con éxito.";
    header('Location: tournaments.php');
    exit();
}
?>
