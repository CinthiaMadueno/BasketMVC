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
require_once('../../controllers/tournamentsController.php');

/**
 * Crea una instancia del controlador de torneos.
 * 
 * @var TournamentsController $controller Controlador para gestionar torneos.
 */
$controller = new TournamentsController();

/**
 * Obtiene el usuario del organizador desde la sesión.
 * 
 * @var string $usuarioOrganizador Nombre del usuario organizador.
 */
$usuarioOrganizador = $_SESSION['usuario_organizador'];

/**
 * Obtiene los torneos asociados al usuario organizador.
 * 
 * @var array $tournaments Lista de torneos obtenidos.
 */
$tournaments = $controller->showTournamentsByUser ($usuarioOrganizador);

/**
 * Muestra mensajes de éxito o error si están presentes en la sesión.
 */
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['success'] . "</div>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
    unset($_SESSION['error']);
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2><i class="fas fa-trophy me-2"></i>Gestión de Torneos</h2>
    </div>

    <div>
        <?php if (!empty($tournaments)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th><i class="fas fa-file-alt me-2"></i>Nombre del Torneo</th>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Sede</th>
                        <th><i class="fas fa-cogs"></i>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tournaments as $torneo): ?>
                        <tr>
                            <td><?= htmlspecialchars($torneo['nombre']) ?></td>
                            <td><?= htmlspecialchars($torneo['sede']) ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <!-- Grupos -->
                                    <a href="groups.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-layer-group"></i> Grupos
                                    </a>
                                    <!-- Equipos -->
                                    <a href="teams.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-users"></i> Equipos
                                    </a>
                                    <!-- Jugadores -->
                                    <a href="players.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-user"></i> Jugadores
                                    </a>
                                    <!-- Jornadas  -->
                                    <a href="days.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-user"></i> Jornadas
                                    </a>
                                    <!-- Calendario de Juegos -->
                                    <a href="matches.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-calendar"></i> Calendario
                                    </a>
                                    <!-- Captura de Resultados -->
                                    <a href="addResults.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-danger btn-sm">
                                        <i class="fas fa-chart-line"></i> Resultados
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">No hay torneos disponibles.</div>
        <?php endif; ?>
    </div>
</div>

<?php
include_once('./template/footer.php');
?>
