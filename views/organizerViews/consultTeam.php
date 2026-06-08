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

/**
 * Obtiene el ID del torneo y del equipo desde la URL.
 * Si no se proporciona, se asigna null.
 * @var int|null $idTorneo ID del torneo.
 * @var int|null $idEquipo ID del equipo.
 */
$idTorneo = $_GET['idTorneo'] ?? null;
$idEquipo = $_GET['id'] ?? null;

/**
 * Verifica si se han proporcionado un ID de torneo y un ID de equipo válidos.
 * Si no, muestra un mensaje de error y termina la ejecución.
 */
if (!$idTorneo || !$idEquipo) {
    echo "<div class='alert alert-danger'>No se ha proporcionado un ID de torneo o equipo válido.</div>";
    exit();
}

// Función para hacer una solicitud a la API
function callAPI($url) {
    $response = file_get_contents($url);
    return json_decode($response, true);
}

// Mensajes de éxito o error
/**
 * Muestra un mensaje de éxito si está presente en la sesión.
 * Luego, se elimina el mensaje de la sesión.
 */
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            {$_SESSION['success']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['success']);
}

/**
 * Muestra un mensaje de error si está presente en la sesión.
 * Luego, se elimina el mensaje de la sesión.
 */
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            {$_SESSION['error']}
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    unset($_SESSION['error']);
}

// Obtener detalles del equipo mediante la API
$teamDetailsURL = "/FINAL/API/getTeamInfo.php?idEquipo={$idEquipo}";
$equipo = callAPI($teamDetailsURL);

if (!$equipo) {
    echo "<div class='alert alert-danger'>No se ha encontrado el equipo.</div>";
    exit();
}

// Obtener los grupos del torneo mediante la API
$groupsURL = "/FINAL/API/getTeamInfo.php?idTorneoGroups={$idTorneo}";
$grupos = callAPI($groupsURL);

// Verifica si se obtuvieron los grupos correctamente
if (!$grupos) {
    echo "<div class='alert alert-danger'>No se han encontrado grupos para el torneo.</div>";
    exit();
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <!-- Volver a la lista de equipos -->
        <a href="teams.php?idTorneo=<?= htmlspecialchars($idTorneo) ?>" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-3" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="mb-0"><i class="fas fa-eye"></i> Consultar Equipo</h5>
        </div>
        <div class="card-body">
            <form>
                <!-- Campo oculto para el ID del torneo -->
                <input type="hidden" name="idTorneo" value="<?= htmlspecialchars($idTorneo) ?>">

                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label for="nombre" class="form-label">
                            <i class="fas fa-users"></i> Nombre del Equipo
                        </label>
                        <input type="text" id="nombre" name="nombre" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['nombre']) ?>" disabled>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="logotipo" class="form-label">
                            <i class="fas fa-image"></i> Logotipo del Equipo
                        </label>
                        <img src="<?= htmlspecialchars($equipo['logotipo']) ?>" alt="Logotipo" style="max-width: 250px; max-height: 250px;" class="d-block shadow-sm mt-2">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="grupo" class="form-label">Selecciona un Grupo</label>
                        <select name="idGrupo" id="idGrupo" class="form-select" disabled>
                            <option value="" disabled >Seleccione un grupo</option>
                            <?php foreach ($grupos as $grupo): ?>
                                <option value="<?= htmlspecialchars($grupo['idGrupo']) ?>" 
                                    <?= (isset($equipo['idGrupo']) && $equipo['idGrupo'] == $grupo['idGrupo']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($grupo['nombreGrupo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label for="capitan" class="form-label">
                            <i class="fas fa-user"></i> Nombre del Capitán
                        </label>
                        <input type="text" id="capitan" name="capitan" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['capitan']) ?>" disabled>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Correo Electrónico
                        </label>
                        <input type="email" id="email" name="email" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['email']) ?>" disabled>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="telefono" class="form-label">
                            <i class="fas fa-phone"></i> Teléfono
                        </label>
                        <input type="tel" id="telefono" name="telefono" class="form-control form-control-sm shadow-sm" value="<?= htmlspecialchars($equipo['telefono']) ?>" disabled>
                    </div>
                </div>
            </form>
        </div>
    </div>

    </div>
</div>

<?php include_once('./template/footer.php'); ?>
