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

/**
 * Obtener el ID del torneo desde la URL.
 * 
 * Se verifica si el ID está presente en la URL. Si está presente, se intenta
 * obtener los detalles del torneo correspondiente. Si no se encuentra el ID,
 * se redirige a la página de torneos con un mensaje de error.
 */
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
        <h2 class="fw-bold">
            <i class="fas fa-edit"></i> Editar Detalles del Torneo
        </h2>
        <a href="tournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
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
            <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Formulario para editar detalles del torneo -->
    <form action="validateEditTournament.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <div id="torneo-details" class="card shadow-sm p-4" style="max-width: 800px; margin: 0 auto;">
            <h4 class="mb-4 text-primary">
                <i class="fas fa-info-circle"></i> Información General
            </h4>

            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">
                        <i class="fas fa-trophy"></i> Nombre del Torneo
                    </label>
                    <input type="text" id="nombre" name="nombre" class="form-control bg-light" value="<?= htmlspecialchars($torneo['nombre']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="organizador" class="form-label">
                        <i class="fas fa-user"></i> Nombre Completo del Organizador
                    </label>
                    <input type="text" id="organizador" name="organizador" class="form-control bg-light" value="<?= htmlspecialchars($torneo['organizador']) ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <label for="sede" class="form-label">
                        <i class="fas fa-map-marker-alt"></i> Sede
                    </label>
                    <input type="text" id="sede" name="sede" class="form-control bg-light" value="<?= htmlspecialchars($torneo['sede']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="patrocinadores" class="form-label">
                        <i class="fas fa-handshake"></i> Patrocinadores
                    </label>
                    <input type="text" id="patrocinadores" name="patrocinadores" class="form-control bg-light" value="<?= htmlspecialchars($torneo['patrocinadores']) ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <label for="usuarioOrganizador" class="form-label">
                        <i class="fas fa-user-circle"></i> Usuario Organizador
                    </label>
                    <input type="text" id="usuarioOrganizador" name="usuarioOrganizador" class="form-control bg-light" value="<?= htmlspecialchars($torneo['usuario_organizador']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="contraseñaOrganizador" class="form-label">
                        <i class="fas fa-lock"></i> Contraseña Organizador (Dejar en blanco para no cambiar)
                    </label>
                    <input type="password" id="contraseñaOrganizador" name="contraseñaOrganizador" class="form-control">
                </div>
            </div>

            <h4 class="mb-4 text-primary">
                <i class="fas fa-gift"></i> Premios
            </h4>

            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <label for="premio1" class="form-label">
                        <i class="fas fa-medal"></i> Premio 1er Lugar
                    </label>
                    <input type="text" id="premio1" name="premio1" class="form-control bg-light" value="<?= htmlspecialchars($torneo['premio_1']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="premio2" class="form-label">
                        <i class="fas fa-award"></i> Premio 2do Lugar
                    </label>
                    <input type="text" id="premio2" name="premio2" class="form-control bg-light" value="<?= htmlspecialchars($torneo['premio_2']) ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <label for="premio3" class="form-label">
                        <i class="fas fa-star"></i> Premio 3er Lugar
                    </label>
                    <input type="text" id="premio3" name="premio3" class="form-control bg-light" value="<?= htmlspecialchars($torneo['premio_3']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="otroPremio" class="form-label">
                        <i class="fas fa-gem"></i> Otro Premio
                    </label>
                    <input type="text" id="otroPremio" name="otroPremio" class="form-control bg-light" value="<?= htmlspecialchars($torneo['otro_premio']) ?>">
                </div>
            </div>

            <h4 class="mb-4 text-primary">
                <i class="fas fa-image"></i> Logotipos del evento
            </h4>

            <div class="row mb-4">
                <div class="col-md-6 text-center mb-3">
                    <label for="logoTorneo" class="form-label">
                        <i class="fas fa-flag"></i> Logotipo del Torneo
                    </label><br>
                    <?php if (!empty($torneo['logo_torneo'])): ?>
                        <img src="<?= htmlspecialchars($torneo['logo_torneo']) ?>" id="logoTorneo" alt="Logotipo del Torneo" class="img-fluid rounded shadow" style="max-width: 280px; height: auto;">
                    <?php else: ?>
                        <p class="text-muted">No hay logotipos disponibles.</p>
                    <?php endif; ?>
                    <input type="file" name="logoTorneo" id="logoTorneo" class="form-control" accept="image/jpeg, image/png, image/gif">
                    <small class="text-muted">Sube un archivo para reemplazar el logotipo actual.</small>
                </div>
                <div class="col-md-6 text-center">
                    <label for="logoPatrocinadores" class="form-label">
                        <i class="fas fa-images"></i> Logotipo de los Patrocinadores (Máximo 3)
                    </label><br>
                    <?php if (!empty($torneo['logos_patrocinadores'])): ?>
                        <?php foreach ($torneo['logos_patrocinadores'] as $logo): ?>
                            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo del patrocinador" class="img-fluid rounded shadow me-2 mb-2" style="max-width: 150px; height: auto;">
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No hay logotipos disponibles.</p>
                    <?php endif; ?>
                    <input type="file" name="logoPatrocinadores[]" class="form-control" accept="image/jpeg, image/png, image/gif" multiple>
                    <small class="text-muted">Sube un archivo para reemplazar el logotipo actual.</small>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-sm px-5 py-2 shadow-sm">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </div>
        </div>
    </form>
</div>


<?php
    include_once('./template/footer.php');
?>
