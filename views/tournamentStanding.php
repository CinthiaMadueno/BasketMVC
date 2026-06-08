<?php

// Iniciar la sesión
session_start();

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Obtener el ID del torneo desde la URL, validando que sea un número entero
$idTorneo = isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo']) ? $_GET['idTorneo'] : 0;

// Llamada a la API para obtener los standings
$apiUrl = "/FINAL/API/getTournamentStandings.php?idTorneo=" . urlencode($idTorneo);

// Realizar la llamada a la API
$response = file_get_contents($apiUrl);

// Verificar si la respuesta de la API fue exitosa
if ($response === false) {
    // Redirigir a la página de consulta de torneos si la llamada falla
    header('Location: consultTournaments.php');
    exit;
}

// Decodificar la respuesta JSON
$standing = json_decode($response, true);

// Manejo de errores en la respuesta de la API
if (isset($standing['error'])) {
    // Redirigir a la página de consulta de torneos si hay un error en la respuesta
    header('Location: consultTournaments.php');
    exit;
}

// Ordenar los equipos por el número de juegos jugados (partidosGanados + partidosPerdidos) de mayor a menor
usort($standing, function ($a, $b) {
    $gamesA = $a['partidosGanados'] + $a['partidosPerdidos'];
    $gamesB = $b['partidosGanados'] + $b['partidosPerdidos'];
    return $gamesB - $gamesA; // Orden descendente
});

?>
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Standing General</h2>
        <a href="consultTournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="table-responsive mt-4">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Equipo</th>
                    <th>Partidos Jugados</th>
                    <th>Partidos Ganados</th>
                    <th>Partidos Perdidos</th>
                    <th>Partidos Default</th> <!-- Columna adicional -->
                    <th>Puntos a Favor</th>
                    <th>Puntos en Contra</th>
                    <th>Diferencia de Puntos</th>
                    <th>Puntaje</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($standing)): ?>
                    <?php foreach ($standing as $index => $team): ?>
                        <?php $rowClass = $team['juegosJugados'] == 0 ? 'table-danger' : ''; ?>
                        <tr class="<?= $rowClass; ?>">
                            <td><?= $index + 1; ?></td>
                            <td>
                                <a href="teamDetails.php?idTorneo=<?= htmlspecialchars($idTorneo); ?>&idEquipo=<?= htmlspecialchars($team['idEquipo']); ?>">
                                    <?= htmlspecialchars($team['nombreEquipo']); ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($team['juegosJugados']); ?></td>
                            <td><?= htmlspecialchars($team['partidosGanados']); ?></td>
                            <td><?= htmlspecialchars($team['partidosPerdidos']); ?></td>
                            <td><?= htmlspecialchars($team['partidosDefault']); ?></td> <!-- Columna de partidos default -->
                            <td><?= htmlspecialchars($team['puntosFavor']); ?></td>
                            <td><?= htmlspecialchars($team['puntosContra']); ?></td>
                            <td><?= htmlspecialchars($team['diferenciaPuntos']); ?></td>
                            <td><?= htmlspecialchars($team['puntaje']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">No hay información del standing disponible.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>



<?php include_once('./template/footer.php'); ?>
