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
require_once('../../controllers/playersController.php');
require_once('../../controllers/matchesController.php');

ini_set('display_errors', 1);  // Activa la visualización de errores
error_reporting(E_ALL); 
/**
 * Obtiene el usuario del organizador desde la sesión.
 * 
 * @var string $usuarioOrganizador Nombre del usuario organizador.
 */
$usuarioOrganizador = $_SESSION['usuario_organizador'];

// Crear instancia del controlador de jugadores
$playersController = new PlayersController();

// Obtener todos los jugadores (puedes filtrar por torneo si es necesario)
$playersList = $playersController->getAllPlayersByUser($usuarioOrganizador); // Aquí se debería obtener todos los jugadores del torneo

?>

<div class="container mt-5">
    <!-- Mostrar mensaje de error o confirmación -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php elseif (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <h1 class="text-center mb-4 text-primary">Estadísticas de Jugadores</h1>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered shadow-lg">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-center">Jugador</th>
                            <th class="text-center">Puntos Totales</th>
                            <th class="text-center">Faltas Totales</th>
                            <th class="text-center">Tiros de 3 puntos Totales</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($playersList)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No hay jugadores disponibles.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($playersList as $player): 
                                // Inicializar variables para los totales de cada jugador
                                $totalPuntos = 0;
                                $totalFaltas = 0;
                                $totalTirosTres = 0;
                                
                                // Obtener las estadísticas de cada jugador
                                $playerStats = $playersController->getPlayerResults($player['idJugador']);

                                if ($playerStats) {
                                    // Si el jugador tiene estadísticas, asignar valores
                                    $totalPuntos = $playerStats['totalPuntos'] > 0 ? $playerStats['totalPuntos'] : 0;
                                    $totalFaltas = $playerStats['totalFaltas'] > 0 ? $playerStats['totalFaltas'] : 0;
                                    $totalTirosTres = $playerStats['totalTirosTres'] > 0 ? $playerStats['totalTirosTres'] : 0;
                                }
                            ?>
                                <tr>
                                    <td class="text-center"><?= $player['nombre'].' '. $player['apellidos'] ?></td>
                                    <td class="text-center"><?= $totalPuntos ?></td>
                                    <td class="text-center"><?= $totalFaltas ?></td>
                                    <td class="text-center"><?= $totalTirosTres ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once('./template/footer.php'); ?>
