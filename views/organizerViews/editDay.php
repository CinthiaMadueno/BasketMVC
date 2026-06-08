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
require_once('../../controllers/daysController.php');

/**
 * Obtiene el ID del torneo y el ID de la jornada desde la URL.
 * Si el ID del torneo es válido, se guarda en la sesión.
 * Si no, se redirige a la página de torneos con un mensaje de error.
 * 
 * @var int|null $idTorneo ID del torneo.
 * @var int|null $idJornada ID de la jornada a editar.
 */
$idTorneo = $_GET['idTorneo'] ?? null;  // Obtener el idTorneo desde la URL
$idJornada = $_GET['idJornada'] ?? null;  // Obtener el id desde la URL, que corresponde a idJornada

if ($idTorneo) {
    $_SESSION['idTorneo'] = $idTorneo; // Guardar el idTorneo en la sesión
} else {
    $_SESSION['error'] = 'El ID del torneo no es válido.';
    header('Location: tournaments.php');
    exit();
}

/**
 * Crea una instancia del controlador de días.
 * @var DaysController $daysController Controlador para gestionar las jornadas.
 */
$daysController = new DaysController();

// Verificar si existe el idJornada (se debe editar una jornada existente)
if (!$idJornada) {
    $_SESSION['error'] = 'No se especificó una jornada para editar.';
    header("Location: days.php?idTorneo=$idTorneo");
    exit();
}

// Traer los datos de la jornada para editar
/**
 * Obtiene los datos de la jornada especificada por el ID.
 * @var array|null $dayData Datos de la jornada obtenidos del controlador.
 */
$dayData = $daysController->getDayById($idJornada);

if (!$dayData) {
    $_SESSION['error'] = 'La jornada no existe.';
    header("Location: days.php?idTorneo=$idTorneo");
    exit();
}

// Asignar los datos de la jornada a variables para su uso en el formulario
$nombre = $dayData['nombre'];
$fecha = $dayData['fecha'];

// Validar el envío del formulario para editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $fecha = trim($_POST['fecha'] ?? '');
    $idTorneo = $_POST['idTorneo'] ?? null;

    // Validar campos
    if (empty($nombre) || empty($fecha) || empty($idTorneo)) {
        $_SESSION['error'] = 'Todos los campos son obligatorios.';
    } elseif (!preg_match('/^[a-zA-Z0-9\s]+$/', $nombre)) {
        $_SESSION['error'] = 'El nombre de la jornada contiene caracteres no válidos.';
    } elseif (!strtotime($fecha)) {
        $_SESSION['error'] = 'La fecha no es válida.';
    } else {
        // Intentar actualizar la jornada
        $resultado = $daysController->updateDay($idJornada, $nombre, $fecha, $idTorneo);

        if ($resultado == true) {
            $_SESSION['success'] = 'Jornada actualizada exitosamente.';
        } else {
            $_SESSION['error'] = 'La Jornada ya existe o ocurrió un error al actualizar la jornada.';
        }
    }

    // Redirigir de nuevo a la misma página
    header("Location: days.php?idTorneo=$idTorneo");
    exit();
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-edit"></i> Editar Jornada
        </h2>
        <a href="days.php?idTorneo=<?= htmlspecialchars($idTorneo) ?>" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center fw-semibold">
            <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center fw-semibold">
            <?= $_SESSION['error'] ?>
            
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Formulario para editar la jornada -->
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre de la Jornada</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($nombre) ?>" required>
        </div>
        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars($fecha) ?>" required>
        </div>
        <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">
        <button type="submit" class="btn btn-primary">Actualizar Jornada</button>
    </form>
</div>

<?php
include_once('./template/footer.php');
?>