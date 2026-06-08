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

/**
 * Obtiene el ID del grupo y el ID del torneo desde la URL.
 * Si no se proporcionan, se muestra un mensaje de error y se termina la ejecución.
 * 
 * @var int|null $idGrupo ID del grupo.
 * @var int|null $idTorneo ID del torneo.
 */
$idGrupo = $_GET['idGrupo'] ?? null;
$idTorneo = $_GET['idTorneo'] ?? null;

if (!$idGrupo || !$idTorneo) {
    echo "<div class='alert alert-danger'>No se ha proporcionado un ID de grupo o torneo válido.</div>";
    exit();
}

/**
 * Crea una instancia del controlador de grupos.
 * Obtiene los detalles del grupo especificado por el ID.
 * 
 * @var GroupsController $controller Controlador para gestionar grupos.
 * @var array|null $group Detalles del grupo obtenido.
 */
$controller = new GroupsController();
$group = $controller->getGroupById($idGrupo);

if (!$group) {
    echo "<div class='alert alert-danger'>El grupo no existe.</div>";
    exit();
}
?>

<div class="container mt-5" style="max-width: 800px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-edit"></i> Editar Grupo</h4>
        </div>
        <div class="card-body">
            <form action="validateGroup.php" method="POST">
                <input type="hidden" name="idGrupo" value="<?= htmlspecialchars($group['idGrupo']) ?>">
                <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">

                <div class="mb-3">
                    <label for="nombreGrupo" class="form-label">
                        <i class="fas fa-tag"></i> Nombre del Grupo
                    </label>
                    <input type="text" id="nombreGrupo" name="nombreGrupo" class="form-control form-control-sm" value="<?= htmlspecialchars($group['nombreGrupo']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="categoria" class="form-label">
                        <i class="fas fa-th-list"></i> Categoría
                    </label>
                    <select id="categoria" name="categoria" class="form-select form-select-sm" required>
                        <option value="1era Fuerza" <?= $group['categoria'] == '1era Fuerza' ? 'selected' : '' ?>>1era Fuerza</option>
                        <option value="2da Fuerza" <?= $group['categoria'] == '2da Fuerza' ? 'selected' : '' ?>>2da Fuerza</option>
                        <option value="Libre" <?= $group['categoria'] == 'Libre' ? 'selected' : '' ?>>Libre</option>
                        <option value="Veteranos" <?= $group['categoria'] == 'Veteranos' ? 'selected' : '' ?>>Veteranos</option>
                        <option value="Empresarial" <?= $group['categoria'] == 'Empresarial' ? 'selected' : '' ?>>Empresarial</option>
                        <option value="Infantil" <?= $group['categoria'] == 'Infantil' ? 'selected' : '' ?>>Infantil</option>
                        <option value="Juvenil" <?= $group['categoria'] == 'Juvenil' ? 'selected' : '' ?>>Juvenil</option>
                        <option value="MiniBasket" <?= $group['categoria'] == 'MiniBasket' ? 'selected' : '' ?>>MiniBasket</option>
                        <option value="Femenil" <?= $group['categoria'] == 'Femenil' ? 'selected' : '' ?>>Femenil</option>
                    </select>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" name="action" value="updateGroup" class="btn btn-success btn-sm px-5 py-2">
                        <i class="fas fa-save me-2"></i> Guardar Cambios
                    </button>
                    <a href="groups.php?idTorneo=<?= htmlspecialchars($idTorneo) ?>" class="btn btn-secondary btn-sm px-5 py-2 ms-2">
                        <i class="fas fa-times me-2"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include_once('./template/footer.php');
?>
