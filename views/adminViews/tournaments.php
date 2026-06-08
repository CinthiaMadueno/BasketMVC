<?php
    session_start();
    // Verificar si el usuario es administrador
    if (!isset($_SESSION['Administrador'])) {
        // Si no es administrador, redirigir al login
        header('Location: ../login.php');
        exit();
    }
    include_once('./template/header.php');
    require_once('../../controllers/tournamentsController.php');

    $controller = new TournamentsController();

    // Mostrar torneos
    $tournaments = $controller->showTournaments(); 


    // Mensajes de éxito o error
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
        <h2 class="fw-bold"><i class="fas fa-trophy me-2"></i>Gestión de Torneos</h2>
        <a href="addTournament.php" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Agregar Torneo
        </a>
    </div>

    <!-- Tabla de Torneos -->
    <div>
        <?php if (!empty($tournaments)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th><i class="fas fa-file-alt me-2"></i>Nombre del Torneo</th>
                        <th><i class="fas fa-handshake me-2"></i>Patrocinadores</th>
                        <th><i class="fas fa-user-tie me-2"></i>Organizador</th>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Sede</th>
                        <th><i class="fas fa-gift me-2"></i>Premios</th>
                        <th><i class="fas fa-cogs"></i>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tournaments as $torneo): ?>
                        <tr>
                            <td><?= htmlspecialchars($torneo['nombre']) ?></td>
                            <td><?= htmlspecialchars($torneo['patrocinadores']) ?></td>
                            <td><?= htmlspecialchars($torneo['organizador']) ?></td>
                            <td><?= htmlspecialchars($torneo['sede']) ?></td>
                            <td>
                                <i class="fas fa-medal me-1"></i> 1er Lugar: <?= htmlspecialchars($torneo['premio_1']) ?><br>
                                <i class="fas fa-medal me-1"></i> 2do Lugar: <?= htmlspecialchars($torneo['premio_2']) ?><br>
                                <i class="fas fa-medal me-1"></i> 3er Lugar: <?= htmlspecialchars($torneo['premio_3']) ?><br>
                                <i class="fas fa-gift me-1"></i> Otro Premio: <?= htmlspecialchars($torneo['otro_premio']) ?>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="consultTournament.php?id=<?= $torneo['idTorneo'] ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="editTournament.php?id=<?= $torneo['idTorneo'] ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="validateDeleteTournament.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este torneo? Esta acción no se puede deshacer.');">
                                        <input type="hidden" name="action" value="deleteTournament">
                                        <input type="hidden" name="id" value="<?= $torneo['idTorneo'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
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
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle me-2"></i>No hay torneos disponibles.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
    include_once('./template/footer.php');
?>
