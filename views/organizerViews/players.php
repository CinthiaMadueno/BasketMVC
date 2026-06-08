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
/**
 * Obtiene el ID del torneo desde la URL o la sesión.
 * Si se proporciona, se guarda en la sesión.
 * Si no es válido, se redirige a la página de torneos con un mensaje de error.
 * 
 * @var int|null $idTorneo ID del torneo.
 */
$idTorneo = $_GET['idTorneo'] ?? $_SESSION['idTorneo'] ?? null;

if ($idTorneo) {
    $_SESSION['idTorneo'] = $idTorneo; // Guardar el idTorneo en la sesión
} else {
    $_SESSION['error'] = 'El ID del torneo no es válido.';
    header('Location: tournaments.php');
    exit();
}

// URL de las APIs
$apiPlayersUrl = "/FINAL/API/getPlayerInfo.php?idTorneo=" . urlencode($idTorneo);

$apiTeamsUrl = "/FINAL/API/getTeamInfo.php?idTorneo=" . urlencode($idTorneo);

// Llamada a la API para obtener jugadores
$responsePlayers = file_get_contents($apiPlayersUrl);
$jugadores = $responsePlayers ? json_decode($responsePlayers, true) : [];

// Llamada a la API para obtener equipos
$responseTeams = file_get_contents($apiTeamsUrl);
$equipos = $responseTeams ? json_decode($responseTeams, true) : [];

// Manejo de errores en la respuesta de las APIs
if (isset($jugadores['error']) || isset($equipos['error'])) {
    $_SESSION['error'] = "Error al obtener la información de la API.";
    header('Location: tournaments.php');
    exit();
}

// Validación del formulario para agregar un jugador
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $fechaNacimiento = $_POST['fechaNacimiento'] ?? '';
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $tipoSangre = trim($_POST['tipoSangre'] ?? '');
    $contactoEmergencia = trim($_POST['contactoEmergencia'] ?? '');
    $idEquipo = $_POST['idEquipo'] ?? '';
    $foto = $_FILES['foto'] ?? null;

    $errores = [];

    // Validar campos requeridos
    if (empty($nombre) || empty($apellidos) || empty($fechaNacimiento) || empty($correo) || empty($telefono) || empty($tipoSangre) || empty($contactoEmergencia) || empty($idEquipo)) {
        $errores[] = "Todos los campos son obligatorios.";
    }

    // Validar formato de correo
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido.";
    }

    // Validar teléfono (10 dígitos)
    if (!preg_match("/^\d{10}$/", $telefono)) {
        $errores[] = "El teléfono debe tener 10 dígitos.";
    }

    // Validar archivo de foto
    if ($foto && $foto['error'] == 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($foto['type'], $allowedTypes)) {
            $errores[] = "El archivo de foto debe ser una imagen JPEG, PNG o GIF.";
        }
        if ($foto['size'] > 5000000) { // 5MB máximo
            $errores[] = "El archivo de foto no debe ser mayor a 5MB.";
        }
    } else {
        $errores[] = "La foto es obligatoria.";
    }

    // Si hay errores, mostrar el mensaje y no procesar
    if (count($errores) > 0) {
        $_SESSION['error'] = implode("<br>", $errores);
    } else {
        // Aquí puedes proceder a registrar el jugador
        $datosJugador = [
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'fechaNacimiento' => $fechaNacimiento,
            'correo' => $correo,
            'telefono' => $telefono,
            'tipoSangre' => $tipoSangre,
            'contactoEmergencia' => $contactoEmergencia,
            'idEquipo' => $idEquipo
        ];

        // Manejar la subida de la foto
        $fotoPath = 'uploads/players/' . basename($foto['name']);
        move_uploaded_file($foto['tmp_name'], $fotoPath);
        $datosJugador['foto'] = $fotoPath;

        $controllerPlayers = new PlayersController();
        if ($controllerPlayers->insertPlayer($datosJugador)) {
            $_SESSION['success'] = "Jugador registrado correctamente.";
            header("Location: players.php?idTorneo=" . $idTorneo);
            exit();
        } else {
            $_SESSION['error'] = "Hubo un error al registrar al jugador.";
        }
    }
}
?>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-list"></i> Lista de Jugadores
        </h2>
        <a href="tournaments.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addPlayerModal">
            <i class="fas fa-user-plus"></i> Agregar Jugador
        </button>
    </div>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center fw-semibold">
            <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center fw-semibold">
            <?= $_SESSION['error'] ?>
            
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Lista de jugadores -->
<div class="table-responsive mt-4">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Equipo</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Fecha de Nacimiento</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($jugadores)): ?>
                <?php foreach ($jugadores as $jugador): ?>
                    <tr>
                        <td><?= htmlspecialchars($jugador['nombre'] . ' ' . $jugador['apellidos']) ?></td>
                        <td><?= htmlspecialchars($jugador['equipo']) ?></td>
                        <td><?= htmlspecialchars($jugador['correo']) ?></td>
                        <td><?= htmlspecialchars($jugador['telefono']) ?></td>
                        <td><?= htmlspecialchars($jugador['fechaNacimiento']) ?></td>
                        <td>
                            <?php if (!empty($jugador['foto'])): ?>
                                <img src="<?= htmlspecialchars($jugador['foto']) ?>" alt="Foto de <?= htmlspecialchars($jugador['nombre']) ?>" class="img-thumbnail" width="100">
                            <?php else: ?>
                                No disponible
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No hay jugadores registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal para agregar jugador -->
<div class="modal fade" id="addPlayerModal" tabindex="-1" aria-labelledby="addPlayerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPlayerModalLabel">
                    <i class="fas fa-user-plus"></i> Agregar Nuevo Jugador
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Primera columna -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="idEquipo" class="form-label">Equipo</label>
                            <select name="idEquipo" id="idEquipo" class="form-select" required>
                                <option value="">Seleccione un equipo</option>
                                <?php foreach ($equipos as $equipo): ?>
                                    <option value="<?= htmlspecialchars($equipo['idEquipo']) ?>"><?= htmlspecialchars($equipo['nombreEquipo']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" id="apellidos" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="fechaNacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fechaNacimiento" id="fechaNacimiento" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo Electrónico</label>
                            <input type="email" name="correo" id="correo" class="form-control" required>
                        </div>
                    </div>
                    <!-- Segunda columna -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" name="telefono" id="telefono" class="form-control" pattern="\d{10}" required>
                        </div>
                        <div class="mb-3">
                            <label for="tipoSangre" class="form-label">Tipo de Sangre</label>
                            <input type="text" name="tipoSangre" id="tipoSangre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="contactoEmergencia" class="form-label">Contacto de Emergencia</label>
                            <input type="text" name="contactoEmergencia" id="contactoEmergencia" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Fotografía</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Registrar Jugador</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<?php
include_once('./template/footer.php');
?>
