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
        <h2><i class="fas fa-medal me-2 "></i>Capturar Resultados</h2>
    </div>

    <div>
        <?php if (!empty($tournaments)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th><i class="fas fa-file-alt me-2"></i>Nombre del Torneo</th>  
                        <!--<th>Patrocinadores</th> -->
                        <!--<th>Organizador</th> -->
                        <th><i class="fas fa-map-marker-alt me-2"></i>Sede</th>
                        <th><i class="fas fa-cogs"></i>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tournaments as $torneo): ?>
                        <tr>
                            <td><?= htmlspecialchars($torneo['nombre']) ?></td>
                            <!--<td><?= htmlspecialchars($torneo['patrocinadores']) ?></td> -->
                            <!--<td><?= htmlspecialchars($torneo['organizador']) ?></td> -->
                            <td><?= htmlspecialchars($torneo['sede']) ?></td>
                            <td>
                                 <a href="tournamentStanding.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-primary">Ver Standing</a>
                                 <a href="groupStanding.php?idTorneo=<?= $torneo['idTorneo'] ?>" class="btn btn-secondary">Ver Grupos</a>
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
