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
require_once('../../controllers/groupsController.php');
require_once('../../controllers/teamsController.php');

/**
 * Obtiene el ID del torneo desde la URL.
 * Si no se proporciona, se muestra un mensaje de error y se termina la ejecución.
 * 
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? null;

/**
 * Crea instancias de los controladores de grupos y equipos.
 * 
 * @var GroupsController $GroupsController Controlador para gestionar grupos.
 * @var TeamsController $teamController Controlador para gestionar equipos.
 */
$GroupsController = new GroupsController();
$teamController = new TeamsController();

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
        <h2 class="fw-bold">
            <i class="fas fa-users me-2"></i> Grupos
        </h2>
        <a href="tournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
        <!-- Botón para abrir el modal de agregar grupo -->
        <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addGroupModal">
            <i class="fas fa-plus-circle"></i> Agregar Grupo
        </button>
    </div>

    <!-- Modal de agregar grupo -->
    <div class="modal fade" id="addGroupModal" tabindex="-1" aria-labelledby="addGroupModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addGroupModalLabel"><i class="fas fa-layer-group"></i> Crear Grupo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="validateGroup.php" method="POST">
                        <!-- Campo oculto para el ID del torneo -->
                        <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">

                        <div class="mb-3">
                            <label for="nombreGrupo" class="form-label">
                                <i class="fas fa-tag"></i> Nombre del Grupo
                            </label>
                            <input type="text" id="nombreGrupo" name="nombreGrupo" class="form-control form-control-sm shadow-sm" required>
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label">
                                <i class="fas fa-th-list"></i> Categoría
                            </label>
                            <select id="categoria" name="categoria" class="form-select form-select-sm shadow-sm" required>
                                <option value="">Selecciona una categoría</option>
                                <option value="1era Fuerza">1era Fuerza</option>
                                <option value="2da Fuerza">2da Fuerza</option>
                                <option value="Libre">Libre</option>
                                <option value="Veteranos">Veteranos</option>
                                <option value="Empresarial">Empresarial</option>
                                <option value="Infantil">Infantil</option>
                                <option value="Juvenil">Juvenil</option>
                                <option value="MiniBasket">MiniBasket</option>
                                <option value="Femenil">Femenil</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            <button type="submit" name="action" value="addGroup" class="btn btn-success btn-sm shadow-sm px-5 py-2">
                                <i class="fas fa-save me-2"></i> Guardar Grupo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <?php
        // Obtener grupos asociados al torneo
        $groups = $GroupsController->getGroupsByTournament($idTorneo);

        if (!empty($groups)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th><i class="fas fa-tag me-2"></i> Nombre del Grupo</th>
                        <th><i class="fas fa-th-list me-2"></i> Categoría</th>
                        <th><i class="fas fa-cogs me-2"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groups as $group): ?>
                        <tr>
                            <td><?= htmlspecialchars($group['nombreGrupo']) ?></td>
                            <td><?= htmlspecialchars($group['categoria']) ?></td>
                            <td>
                                <!-- Enlace para editar -->
                                <a href="editGroup.php?idGrupo=<?= $group['idGrupo'] ?>&idTorneo=<?= $idTorneo ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <!-- Botón para eliminar -->
                                <form action="../../controllers/groupsController.php" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este grupo? Esta acción no se puede deshacer.');">
                                    <input type="hidden" name="action" value="deleteGroup">
                                    <input type="hidden" name="idGrupo" value="<?= $group['idGrupo'] ?>">
                                    <input type="hidden" name="idTorneo" value="<?= $idTorneo ?>"> <!-- Pasar el idTorneo -->
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">No hay grupos disponibles para este torneo.</div>
        <?php endif; ?>
    </div>
</div>

<?php
include_once('./template/footer.php');
?>

