<?php
session_start();
include_once('./template/header.php');
require_once('../controllers/jornadaController.php');

/**
 * Verifica si el usuario es Organizador. Si no lo es, redirige a la página de inicio
 */
if (!isset($_SESSION['Organizador'])) {
    header('Location: ../../index.php');
    exit();
}

/**
 * Obtiene el ID del torneo y la jornada desde la URL.
 * Si no se proporciona, se asigna null.
 * @var int|null $idTorneo ID del torneo.
 * @var int|null $jornada Número de la jornada.
 */
$idTorneo = isset($_GET['idTorneo']) ? $_GET['idTorneo'] : null;
$jornada = isset($_GET['jornada']) ? $_GET['jornada'] : null;

/**
 * Verifica si se han proporcionado un ID de torneo y un número de jornada válidos.
 * Si no, redirige a la página de jornadas con el ID del torneo.
 */
if (!$idTorneo || !$jornada) {
    header('Location: jornadas.php?idTorneo=' . $idTorneo);
    exit();
}

/**
 * Crea una instancia del controlador de jornadas.
 * Obtiene los resultados de la jornada especificada.
 * @var JornadaController $jornadaController Controlador de jornadas.
 * @var array $resultados Resultados obtenidos de la jornada.
 */
$jornadaController = new JornadaController();
$resultados = $jornadaController->getResultadosByJornada($idTorneo, $jornada); 
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Resultados de la Jornada #<?= $jornada ?></h1>
    <a href="jornadas.php?idTorneo=<?= $idTorneo ?>" class="btn btn-secondary mb-4">Volver a Jornadas</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Equipo 1</th>
                <th>Equipo 2</th>
                <th>Marcador</th>
                <th>Máximos Anotadores</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resultados as $resultado): ?>
                <tr>
                    <td><?= $resultado['equipo1'] ?></td>
                    <td><?= $resultado['equipo2'] ?></td>
                    <td><?= $resultado['marcador1'] ?> - <?= $resultado['marcador2'] ?></td>
                    <td>
                        <strong>Ganador:</strong> <?= $resultado['maximosGanador'] ?><br>
                        <strong>Perdedor:</strong> <?= $resultado['maximosPerdedor'] ?>
                    </td>
                    <td><?= $resultado['estado'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once('./template/footer.php'); ?>