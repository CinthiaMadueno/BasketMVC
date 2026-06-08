<?php
    include_once('./template/header.php');
    require_once('../controllers/tournamentsController.php');

    $controller = new TournamentsController();
    $tournaments = $controller->showTournaments();

?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Lista de Torneos</h1>

    <?php if (!empty($tournaments)): ?>
        <div class="row">
            <?php foreach ($tournaments as $tournament): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="fas fa-trophy"></i> <?= htmlspecialchars($tournament['nombre']); ?></h5>
                            <p class="card-text"><strong>Organizador:</strong> <?= htmlspecialchars($tournament['organizador']); ?></p>
                            <p class="card-text"><strong>Sede:</strong> <?= htmlspecialchars($tournament['sede']); ?></p>
                            <p class="card-text">
                                <strong>Premios:</strong><br>
                                1er Lugar: <?= htmlspecialchars($tournament['premio_1']); ?><br>
                                2do Lugar: <?= htmlspecialchars($tournament['premio_2']); ?><br>
                                3er Lugar: <?= htmlspecialchars($tournament['premio_3']); ?>
                            </p>
                            <a href="tournamentDetails.php?idTorneo=<?= $tournament['idTorneo']; ?>" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-info-circle"></i> Ver detalles
                            </a>
                            <a href="tournamentStanding.php?idTorneo=<?= $tournament['idTorneo']; ?>" class="btn btn-secondary w-100 mb-2">
                                <i class="fas fa-list-ol"></i> Ver standing general
                            </a>
                            <a href="tournamentMatches.php?idTorneo=<?= $tournament['idTorneo']; ?>" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-calendar-alt"></i> Ver rol de juegos
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="alert alert-warning text-center">No hay torneos disponibles.</p>
    <?php endif; ?>
</div>

<?php include_once('./template/footer.php'); ?>
