<?php
/**
 * Inicia la sesión y verifica si el usuario tiene privilegios de administrador.
 * Si el usuario no es un administrador, se redirige a la página de inicio de sesión.
 */

// Inicia la sesión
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
?>

<div class="container mt-5">
    <!-- Mostrar mensaje de éxito -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success']; ?>
            
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Mostrar mensaje de error -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-times-circle me-2"></i><?= $_SESSION['error']; ?>
            
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Botón de volver -->
    <div class="text-center mb-4">
        <a href="tournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Formulario -->
    <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Agregar Torneo</h5>
        </div>
        <div class="card-body">
            <form action="validateAddTournament.php" method="POST" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">
                            <i class="fas fa-file-alt me-2"></i>Nombre del Torneo
                        </label>
                        <input type="text" id="nombre" name="nombre" class="form-control shadow-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label for="organizador" class="form-label">
                            <i class="fas fa-user-tie me-2"></i>Nombre Completo del Organizador
                        </label>
                        <input type="text" id="organizador" name="organizador" class="form-control shadow-sm" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="sede" class="form-label">
                            <i class="fas fa-map-marker-alt me-2"></i>Sede
                        </label>
                        <input type="text" id="sede" name="sede" class="form-control shadow-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label for="usuarioOrganizador" class="form-label">
                            <i class="fas fa-user me-2"></i>Usuario Organizador
                        </label>
                        <input type="text" id="usuarioOrganizador" name="usuarioOrganizador" class="form-control shadow-sm" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="contraseñaOrganizador" class="form-label">
                            <i class="fas fa-lock me-2"></i>Contraseña Organizador
                        </label>
                        <input type="password" id="contraseñaOrganizador" name="contraseñaOrganizador" class="form-control shadow-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label for="logoTorneo" class="form-label">
                            <i class="fas fa-image me-2"></i>Logotipo del Torneo
                        </label>
                        <input type="file" id="logoTorneo" name="logoTorneo" class="form-control shadow-sm" accept="image/jpeg, image/png, image/gif" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="logoPatrocinadores" class="form-label">
                            <i class="fas fa-handshake me-2"></i>Logotipo de los Patrocinadores (Máximo 3)
                        </label>
                        <input type="file" name="logoPatrocinadores[]" class="form-control shadow-sm" accept="image/jpeg, image/png, image/gif" multiple>
                    </div>
                    <div class="col-md-6">
                        <label for="patrocinadores" class="form-label">
                            <i class="fas fa-handshake-alt me-2"></i>Patrocinadores
                        </label>
                        <textarea id="patrocinadores" name="patrocinadores" class="form-control shadow-sm" rows="3" required></textarea>
                    </div>
                </div>

                <!-- Premios -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="premio1" class="form-label">
                            <i class="fas fa-medal me-2"></i>1er Lugar
                        </label>
                        <input type="text" id="premio1" name="premio1" class="form-control shadow-sm" required>
                    </div>
                    <div class="col-md-4">
                        <label for="premio2" class="form-label">
                            <i class="fas fa-medal me-2"></i>2do Lugar
                        </label>
                        <input type="text" id="premio2" name="premio2" class="form-control shadow-sm" required>
                    </div>
                    <div class="col-md-4">
                        <label for="premio3" class="form-label">
                            <i class="fas fa-medal me-2"></i>3er Lugar
                        </label>
                        <input type="text" id="premio3" name="premio3" class="form-control shadow-sm" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="otroPremio" class="form-label">
                        <i class="fas fa-gift me-2"></i>Otro Premio
                    </label>
                    <input type="text" id="otroPremio" name="otroPremio" class="form-control shadow-sm" required>
                </div>

                <!-- Botón agregar -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-sm px-5 py-2 shadow-sm">
                        <i class="fas fa-save me-2"></i>Agregar Torneo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php
include_once('./template/footer.php');
?>
