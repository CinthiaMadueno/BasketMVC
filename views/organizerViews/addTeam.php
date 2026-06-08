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
require_once('../../controllers/teamsController.php');
require_once('../../controllers/groupsController.php');

/**
 * Obtiene el ID del torneo desde la URL.
 * Si no se proporciona, se asigna null.
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? null;

/**
 * Crea una instancia del controlador de grupos.
 * Obtiene los grupos asociados al torneo especificado.
 * @var GroupsController $controller Controlador de grupos.
 * @var array $grupos Lista de grupos obtenidos del controlador.
 */
$controller = new GroupsController();
$grupos = $controller->getGroupsByTournament($idTorneo);

/**
 * Verifica si se ha proporcionado un ID de torneo válido.
 * Si no, muestra un mensaje de error y termina la ejecución.
 */
if (!$idTorneo) {
    echo "<div class='alert alert-danger'>No se ha proporcionado un ID de torneo válido.</div>";
    exit();
}

// Mensajes de éxito o error
/**
 * Muestra un mensaje de éxito si está presente en la sesión.
 * Luego, se elimina el mensaje de la sesión.
 */
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            {$_SESSION['success']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['success']);
}

/**
 * Muestra un mensaje de error si está presente en la sesión.
 * Luego, se elimina el mensaje de la sesión.
 */
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            {$_SESSION['error']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['error']);
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <a href="teams.php?idTorneo=<?= htmlspecialchars($idTorneo) ?>" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="mb-0"><i class="fas fa-trophy"></i> Agregar Equipo</h5>
        </div>
        <div class="card-body">
            <form action="validateTeam.php" method="POST" enctype="multipart/form-data">
                <!-- Campo oculto para el ID del torneo -->
                <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">

                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label for="nombre" class="form-label" >
                            <i class="fas fa-users"></i> Nombre del Equipo
                        </label>
                        <input type="text" id="nombre" name="nombre" class="form-control form-control-sm shadow-sm" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="logotipo" class="form-label" >
                            <i class="fas fa-image"></i> Logotipo del Equipo
                        </label>
                        <input type="file" id="logotipo" name="logotipo" class="form-control form-control-sm shadow-sm" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="grupo" class="form-label">Selecciona un Grupo</label>
                        <select name="idGrupo" id="idGrupo" class="form-select" required>
                            <option value="">Seleccione un grupo</option>
                            <?php foreach ($grupos as $grupo): ?>
                                <option value="<?= htmlspecialchars($grupo['idGrupo']) ?>"><?= htmlspecialchars($grupo['nombreGrupo']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label for="capitan" class="form-label" >
                            <i class="fas fa-user"></i> Nombre del Capitán
                        </label>
                        <input type="text" id="capitan" name="capitan" class="form-control form-control-sm shadow-sm" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label" >
                            <i class="fas fa-envelope"></i> Correo Electrónico del capitan 
                        </label>
                        <input type="email" id="email" name="email" class="form-control form-control-sm shadow-sm" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="telefono" class="form-label">
                            <i class="fas fa-phone"></i> Teléfono del Capitan
                        </label>
                        <input type="tel" id="telefono" name="telefono" class="form-control form-control-sm shadow-sm" required 
                            pattern="\d{10}" title="El número de teléfono debe contener exactamente 10 dígitos.">
                    </div>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" name="action" value="addTeam" class="btn btn-success btn-sm shadow-sm px-5 py-2">
                        <i class="fas fa-save me-2"></i> Guardar datos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php 
    include_once('./template/footer.php'); 
?>
