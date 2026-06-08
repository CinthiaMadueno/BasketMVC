<?php
require '../libs/fpdf/fpdf.php'; // Asegúrate de tener FPDF instalado
require_once('../controllers/matchesController.php');
require_once('../controllers/teamsController.php');
require_once('../controllers/tournamentsController.php');

// Obtener parámetros de la URL
$idTorneo = isset($_GET['idTorneo']) && ctype_digit($_GET['idTorneo']) ? $_GET['idTorneo'] : 0;
$week = isset($_GET['week']) && ctype_digit($_GET['week']) ? $_GET['week'] : date('W');

// Validar el torneo
if ($idTorneo === 0) {
    die('Torneo no encontrado.');
}

// Crear instancias de controladores
$matchesController = new MatchesController();
$tournamentsController = new TournamentsController();
$teamsController = new TeamsController();

// Obtener nombre del torneo
$tournament = $tournamentsController->getTournamentById($idTorneo);
$tournamentName = $tournament ? $tournament['nombre'] : 'Torneo no encontrado';

// Obtener partidos de la semana seleccionada
$matches = $matchesController->getMatchesByWeek($week, $idTorneo);

// Verificar si hay partidos
if (empty($matches)) {
    // Mostrar mensaje con diseño si no hay partidos
    include_once('./template/header.php');
    ?>
    <div class="container mt-5">
        <div class="alert alert-warning text-center">
            <h4 class="alert-heading">No hay partidos disponibles para la semana <?= htmlspecialchars($week); ?>.</h4>
            <p>Por favor, selecciona otra semana o revisa los partidos programados.</p>
            <a href="tournamentMatches.php?idTorneo=<?= $tournament['idTorneo']; ?>" class="btn btn-primary">
                Volver a la lista de partidos
            </a>
        </div>
    </div>
    <?php
    include_once('./template/footer.php');
    exit;
}

// Crear una nueva instancia de FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Título del PDF
$pdf->Cell(0, 10, 'Lista de Juegos - ' . htmlspecialchars($tournamentName) . ' - Semana ' . $week, 0, 1, 'C');
$pdf->Ln(10);

// Encabezados de la tabla
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 200, 200); // Fondo gris claro para los encabezados
$pdf->Cell(30, 10, 'Fecha', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Equipo Local', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Equipo Visitante', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Hora', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Lugar', 1, 1, 'C', true);

// Filas de la tabla
$pdf->SetFont('Arial', '', 12);
foreach ($matches as $match) {
    $equipoLocal = $teamsController->getTeamById($match['idEquipoLocal']);
    $equipoVisitante = $teamsController->getTeamById($match['idEquipoVisitante']);

    $pdf->Cell(30, 10, $match['fecha'], 1, 0, 'C');
    $pdf->Cell(40, 10, htmlspecialchars($equipoLocal['nombre']), 1, 0, 'C');
    $pdf->Cell(40, 10, htmlspecialchars($equipoVisitante['nombre']), 1, 0, 'C');
    $pdf->Cell(30, 10, $match['hora'], 1, 0, 'C');
    $pdf->Cell(40, 10, $match['sede'], 1, 1, 'C');
}

// Salida del PDF - Opción 'I' para mostrar en el navegador
$pdf->Output('I', 'Lista_de_Juegos_' . $tournamentName . '_Semana_' . $week . '.pdf'); // 'I' abre en el navegador

?>
