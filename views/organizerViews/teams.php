<?php
require_once('./template/header.php');

session_start();

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio.
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

/**
 * Obtiene el ID del torneo desde la URL.
 * 
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? null;

if (!$idTorneo) {
    echo "<div class='alert alert-danger'>No se ha seleccionado un torneo válido.</div>";
    exit();
}

// API URL para obtener los equipos
$apiUrl = "/FINAL/API/getTeamInfo.php?idTorneo=" . urlencode($idTorneo);

// Inicializar equipos
$equipos = [];

// Llamada a la API
try {
    $response = file_get_contents($apiUrl);
    if ($response === FALSE) {
        throw new Exception("Error al obtener datos de la API.");
    }

    // Decodificar la respuesta JSON
    $equipos = json_decode($response, true);

    // Verificar si ocurrió un error en la API
    if (isset($equipos['error'])) {
        echo "<div class='alert alert-danger'>" . htmlspecialchars($equipos['error']) . "</div>";
        exit();
    }
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Error al conectar con la API: " . htmlspecialchars($e->getMessage()) . "</div>";
    exit();
}

/**
 * Muestra mensajes de éxito o error si están presentes en la sesión.
 */
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success'>" . htmlspecialchars($_SESSION['success']) . "</div>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger'>" . htmlspecialchars($_SESSION['error']) . "</div>";
    unset($_SESSION['error']);
}
?>

<div class="container mt-5" id="equipos">
    <div class="text-center mb-4">
        <h2>Gestión de Equipos</h2>
        <a href="tournaments.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
        <a href="addTeam.php?idTorneo=<?= isset($_GET['idTorneo']) ? htmlspecialchars($_GET['idTorneo']) : '' ?>" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Agregar Equipo
        </a>
    </div>
    <div>
    <?php if (!empty($equipos)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th><i class="fas fa-users"></i> Nombre del Equipo</th>
                    <th><i class="fas fa-users"></i> Grupo</th>
                    <th><i class="fas fa-user"></i> Capitán</th>
                    <th><i class="fas fa-envelope"></i> Email</th>
                    <th><i class="fas fa-phone"></i> Teléfono</th>
                    <th><i class="fas fa-cogs"></i> Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipos as $equipo): ?>
                    <tr>
                        <td><?= htmlspecialchars($equipo['nombreEquipo']) ?></td>
                        <td><?= htmlspecialchars($equipo['nombreGrupo'] ?? 'Sin grupo') ?></td>
                        <td><?= htmlspecialchars($equipo['capitan']) ?></td>
                        <td><?= htmlspecialchars($equipo['email']) ?></td>
                        <td><?= htmlspecialchars($equipo['telefono']) ?></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="consultTeam.php?id=<?= urlencode($equipo['idEquipo']) ?>&idTorneo=<?= urlencode($idTorneo) ?>" 
                                   class="btn btn-info btn-sm mr-2 ml-2"><i class="fas fa-eye"></i></a>
                                <a href="editTeam.php?id=<?= urlencode($equipo['idEquipo']) ?>&idTorneo=<?= urlencode($idTorneo) ?>" 
                                   class="btn btn-success btn-sm mr-2 ml-2"><i class="fas fa-edit"></i></a>
                                <form action="validateDeleteTeam.php" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este equipo? Esta acción no se puede deshacer.');" class="mb-0">
                                    <input type="hidden" name="action" value="deleteTeam">
                                    <input type="hidden" name="idEquipo" value="<?= $equipo['idEquipo'] ?>">
                                    <input type="hidden" name="idTorneo" value="<?= $idTorneo ?>"> 
                                    <button type="submit" class="btn btn-danger btn-sm mr-2 ml-2">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No hay equipos registrados para este torneo.</div>
    <?php endif; ?>
</div>
</div>

<?php
include_once('./template/footer.php');
?>