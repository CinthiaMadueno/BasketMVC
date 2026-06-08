<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 * 
 * También incluye el encabezado de la plantilla y maneja la obtención de detalles de un torneo
 * a partir de su ID proporcionado en la URL.
 */

// Iniciar la sesión
session_start();

/**
 * Verifica si el usuario es administrador.
 * Si no se encuentra la variable de sesión 'Administrador', 
 * se redirige al usuario a la página de inicio de sesión.
 */
if (!isset($_SESSION['Administrador'])) {
    // Redirigir al login si no es administrador
    header('Location: ../login.php');
    exit();
}

// Incluir el encabezado de la plantilla
include_once('./template/header.php');

// Incluir el controlador de torneos
require_once('../../controllers/tournamentsController.php');

// Crear una instancia del controlador de torneos
$controller = new TournamentsController();

// Obtener el ID del torneo desde la URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    // Obtener detalles del torneo con el ID
    $torneo = $controller->getTournamentById($id);
} else {
    // Si no hay ID en la URL, redirigir a la página principal
    $_SESSION['error'] = 'ID de torneo inválido.';
    header('Location: tournaments.php');
    exit();
}
?>
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-trophy"></i> Detalles del Torneo</h2>
        <a href="tournaments.php" class="btn btn-secondary mt-3"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center fw-semibold">
            <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center fw-semibold">
            <i class="fas fa-times-circle"></i> <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Detalles del Torneo -->
    <div id="torneo-details" class="card shadow-sm p-4" style="max-width: 800px; margin: 0 auto;">
        <h4 class="mb-4 text-primary"><i class="fas fa-info-circle"></i> Información General</h4>

        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label"><i class="fas fa-pen"></i> Nombre del Torneo</label>
                <input type="text" id="nombre" class="form-control bg-light" value="<?= htmlspecialchars($torneo['nombre']) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label for="organizador" class="form-label"><i class="fas fa-user-tie"></i> Organizador</label>
                <input type="text" id="organizador" class="form-control bg-light" value="<?= htmlspecialchars($torneo['organizador']) ?>" disabled>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label for="sede" class="form-label"><i class="fas fa-map-marker-alt"></i> Sede</label>
                <input type="text" id="sede" class="form-control bg-light" value="<?= htmlspecialchars($torneo['sede']) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label for="patrocinadores" class="form-label"><i class="fas fa-handshake"></i> Patrocinadores</label>
                <input type="text" id="patrocinadores" class="form-control bg-light" value="<?= htmlspecialchars($torneo['patrocinadores']) ?>" disabled>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label for="usuarioOrganizador" class="form-label"><i class="fas fa-user"></i> Usuario Organizador</label>
                <input type="text" id="usuarioOrganizador" class="form-control bg-light" value="<?= htmlspecialchars($torneo['usuario_organizador']) ?>" disabled>
            </div>
        </div>

        <h4 class="mb-4 text-primary"><i class="fas fa-gift"></i> Premios</h4>

        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label for="premio1" class="form-label"><i class="fas fa-medal"></i> Premio 1er Lugar</label>
                <input type="text" id="premio1" class="form-control bg-light" value="<?= htmlspecialchars($torneo['premio_1']) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label for="premio2" class="form-label"><i class="fas fa-award"></i> Premio 2do Lugar</label>
                <input type="text" id="premio2" class="form-control bg-light" value="<?= htmlspecialchars($torneo['premio_2']) ?>" disabled>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label for="premio3" class="form-label"><i class="fas fa-trophy"></i> Premio 3er Lugar</label>
                <input type="text" id="premio3" class="form-control bg-light" value="<?= htmlspecialchars($torneo['premio_3']) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label for="otroPremio" class="form-label"><i class="fas fa-gift"></i> Otro Premio</label>
                <input type="text" id="otroPremio" class="form-control bg-light" value="<?= htmlspecialchars($torneo['otro_premio']) ?>" disabled>
            </div>
        </div>

        <h4 class="mb-4 text-primary"><i class="fas fa-images"></i> Logotipos del Evento</h4>

        <div class="row mb-4">
            <div class="col-md-6 text-center mb-3">
                <label for="logoTorneo" class="form-label"><i class="fas fa-flag"></i> Logotipo del Torneo</label><br>
                <?php if (!empty($torneo['logo_torneo'])): ?>
                    <img src="<?= htmlspecialchars($torneo['logo_torneo']) ?>" id="logoTorneo" alt="Logotipo del Torneo" class="img-fluid rounded shadow" style="max-width: 280px; height: auto;">
                <?php else: ?>
                    <p class="text-muted">No hay logotipos disponibles.</p>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-center">
                <label for="logosPatrocinadores" class="form-label"><i class="fas fa-handshake"></i> Logotipos de los Patrocinadores</label><br>
                <?php
                if (!empty($torneo['logos_patrocinadores'])):
                    foreach ($torneo['logos_patrocinadores'] as $logo):
                        ?>
                        <img src="<?= htmlspecialchars($logo) ?>" alt="Logo del patrocinador" class="img-fluid rounded shadow me-2 mb-2" style="max-width: 150px; height: auto;">
                    <?php
                    endforeach;
                else:
                    ?>
                    <p class="text-muted">No hay logotipos disponibles.</p>
                <?php
                endif;
                ?>
            </div>
        </div>
    </div>
</div>

<?php
    include_once('./template/footer.php');
?>
