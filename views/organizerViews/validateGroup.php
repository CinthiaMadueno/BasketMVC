<?php
session_start();

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

// Incluir el controlador y el modelo necesario
require_once('../../controllers/groupsController.php');

/**
 * Verifica si los campos del formulario están correctamente definidos.
 * Si se reciben los campos 'nombreGrupo', 'categoria' e 'idTorneo', se procede a procesar los datos.
 */
if (isset($_POST['nombreGrupo'], $_POST['categoria'], $_POST['idTorneo'])) {
    // Obtener los datos del formulario
    $nombreGrupo = trim($_POST['nombreGrupo']);
    $categoria = $_POST['categoria'];
    $idTorneo = $_POST['idTorneo'];
    $idGrupo = $_POST['idGrupo'] ?? null;  // Si no está presente, será nulo (agregar nuevo grupo)

    // Validar si los campos no están vacíos
    if (empty($nombreGrupo) || empty($categoria)) {
        $_SESSION['error'] = "Todos los campos son obligatorios.";
        header("Location: createGroup.php?idTorneo=" . $idTorneo);
        exit();
    }

    // Crear un arreglo con los datos
    $data = [
        'nombreGrupo' => $nombreGrupo,
        'categoria' => $categoria,
        'idTorneo' => $idTorneo
    ];

    // Crear una instancia del controlador de grupos
    $controller = new GroupsController();

    // Si hay un idGrupo, significa que estamos editando
    if ($idGrupo) {
        // Agregar el idGrupo al arreglo de datos para la edición
        $data['idGrupo'] = $idGrupo;

        // Llamar al método para editar el grupo, pasando el arreglo de datos
        $result = $controller->editGroup($idGrupo, $data);
        
        // Verificar el resultado de la edición
        if ($result) {
            $_SESSION['success'] = "Grupo editado exitosamente.";
            header("Location: groups.php?idTorneo=" . $idTorneo);
        } else {
            $_SESSION['error'] = "Hubo un error al editar el grupo. Inténtalo nuevamente.";
            header("Location: editGroup.php?idGrupo=" . $idGrupo . "&idTorneo=" . $idTorneo);
        }
    } else {
        // Si no hay un idGrupo, significa que estamos agregando un nuevo grupo
        // Llamar al método para crear el grupo, pasando el arreglo de datos
        $result = $controller->createGroup($data);

        // Verificar el resultado
        if ($result) {
            $_SESSION['success'] = "Grupo creado exitosamente.";
            header("Location: groups.php?idTorneo=" . $idTorneo);
        } else {
            $_SESSION['error'] = "Hubo un error al crear el grupo. Inténtalo nuevamente.";
            header("Location: createGroup.php?idTorneo=" . $idTorneo);
        }
    }
} else {
    // Si no se recibieron los datos correctamente
    $_SESSION['error'] = "Faltan datos para crear o editar el grupo.";
    header("Location: createGroup.php?idTorneo=" . $_POST['idTorneo']);
}

exit();
?>