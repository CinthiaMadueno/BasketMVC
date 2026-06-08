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
 * Obtiene el ID del equipo desde la URL.
 * Si no se proporciona, se muestra un mensaje de error y se termina la ejecución.
 * 
 * @var int|null $idEquipo ID del equipo.
 */
$idEquipo = $_GET['id'] ?? null;

if (!$idEquipo) {
    echo "<div class='alert alert-danger'>No se ha proporcionado un ID de equipo válido.</div>";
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

/**
 * Crea una instancia del controlador de equipos y obtiene los detalles del equipo especificado.
 * Si no se encuentra el equipo, se muestra un mensaje de error y se termina la ejecución.
 * 
 * @var TeamsController $controller Controlador para gestionar equipos.
 * @var array|null $equipo Detalles del equipo obtenido.
 */
$controller = new TeamsController();
$equipo = $controller->getTeamById($idEquipo);

if (!$equipo) {
    echo "<div class='alert alert-danger'>No se ha encontrado el equipo.</div>";
    exit();
}

/**
 * Obtiene el ID del torneo asociado al equipo.
 * Se asume que la tabla de equipos tiene una columna 'idTorneo'.
 * 
 * @var int $idTorneo ID del torneo asociado al equipo.
 */
$idTorneo = $equipo['idTorneo'];  // Suponiendo que tu tabla de equipos tiene una columna 'idTorneo'

/**
 * Crea una instancia del controlador de grupos y obtiene los grupos asociados al torneo.
 * 
 * @var GroupsController $controller Controlador para gestionar grupos.
 * @var array $grupos Lista de grupos obtenidos del controlador.
 */
$controller = new GroupsController();
$grupos = $controller->getGroupsByTournament($idTorneo);
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <!-- Volver a la lista de equipos -->
        <a href="teams.php?idTorneo=<?= htmlspecialchars($idTorneo) ?>" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="mb-0">Editar Equipo</h5>
        </div>
        <div class="card-body">
            <form action="validateTeam.php" method="POST" enctype="multipart/form-data">
                <!-- Campo oculto para el ID del torneo y el ID del equipo -->
                <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">
                <input type="hidden" name="idEquipo" value="<?= htmlspecialchars($idEquipo) ?>">

                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label for="nombre" class="form-label" >
                            <i class="fas fa-users"></i>Nombre del Equipo
                        </label>
                        <input type="text" id="nombre" name="nombre" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['nombre']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="logotipo" class="form-label">
                            <i class="fas fa-image"></i> Logotipo del Equipo
                        </label>
                        <img src="<?= htmlspecialchars($equipo['logotipo']) ?>" alt="Logotipo" style="width: 50px; height: 50px;">
                        <input type="file" id="logotipo" name="logotipo" class="form-control form-control-sm shadow-sm">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="grupo" class="form-label">Selecciona un Grupo</label>
                        <select name="idGrupo" id="idGrupo" class="form-select" required>
                            <option value="">Seleccione un grupo</option>
                            <?php foreach ($grupos as $grupo): ?>
                                <option value="<?= htmlspecialchars($grupo['idGrupo']) ?>" 
                                    <?= (isset($equipo['idGrupo']) && $equipo['idGrupo'] == $grupo['idGrupo']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($grupo['nombreGrupo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label for="capitan" class="form-label">
                            <i class="fas fa-user"></i> Nombre del Capitán
                        </label>
                        <input type="text" id="capitan" name="capitan" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['capitan']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Correo Electrónico
                        </label>
                        <input type="email" id="email" name="email" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['email']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="telefono" class="form-label">
                            <i class="fas fa-phone"></i> Teléfono
                        </label>
                        <input type="tel" id="telefono" name="telefono" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['telefono']) ?>" required>
                    </div>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" name="action" value="updateTeam" class="btn btn-success btn-sm shadow-sm px-5 py-2">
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
