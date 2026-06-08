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
 * Obtiene el ID del torneo desde la URL o la sesión.
 * Si no se proporciona, se redirige a la página de torneos con un mensaje de error.
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? $_SESSION['idTorneo'] ?? null;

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

// Validar el envío del formulario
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
        // Intentar registrar la jornada
        $resultado = $daysController->addDay($nombre, $fecha, $idTorneo);

        if ($resultado == true) {
            $_SESSION['success'] = 'Jornada registrada exitosamente.';
        } else {
            $_SESSION['error'] = 'La jornada ya existe o ocurrió un error.';
        }
    }

    // Redirigir a la misma página con el ID del torneo
    header("Location: " . $_SERVER['PHP_SELF'] . "?idTorneo=$idTorneo");
    exit();
}

// Obtener las jornadas para mostrar en la tabla
/**
 * Obtiene las jornadas asociadas al torneo especificado.
 * @var array $jornadas Lista de jornadas obtenidas del controlador.
 */
$jornadas = $daysController->showDays($idTorneo);
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-calendar"></i> Jornadas Registradas
        </h2>
        <a href="tournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#modalAgregarJornada">
            <i class="fas fa-plus"></i> Agregar Jornada
        </button>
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

    <!-- Lista de jornadas -->
    <div class="table-responsive mt-3">
        <?php if (!empty($jornadas)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="text-center">Nombre</th>
                        <th class="text-center">Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jornadas as $jornada): ?>
                        <tr>
                            <td class="text-center"><?= htmlspecialchars($jornada['nombre']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($jornada['fecha']) ?></td>
                            <td class="text-center">
                                <a href="editDay.php?idJornada=<?= htmlspecialchars($jornada['idJornada']) ?>&idTorneo=<?= htmlspecialchars($idTorneo) ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form method="POST" action="deleteDay.php" style="display:inline;">
                                    <input type="hidden" name="idJornadaEliminar" value="<?= htmlspecialchars($jornada['idJornada']) ?>">
                                    <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar esta jornada?')">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info text-center" role="alert">
                No hay jornadas registradas para este torneo.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal para agregar nueva jornada -->
<div class="modal fade" id="modalAgregarJornada" tabindex="-1" aria-labelledby="modalAgregarJornadaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAgregarJornadaLabel">
                    <i class="fas fa-plus"></i> Registrar Nueva Jornada
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre de la Jornada</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Ej. Jornada 1">
                </div>
                <div class="mb-3">
                    <label for="fecha" class="form-label">Fecha de la Jornada</label>
                    <input type="date" class="form-control" id="fecha" name="fecha" required>
                </div>
                <!-- ID del Torneo como campo oculto -->
                <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Registrar Jornada</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<?php include_once('./template/footer.php'); ?>
