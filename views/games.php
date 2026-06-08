<?php
// Incluir el controlador de juegos
require_once 'controllers/GamesController.php';

// Crear instancia del controlador
$controller = new GamesController();

// Obtener los juegos
$games = $controller->showAllGames();

// Verificar si hay juegos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Juegos</title>
    
    <!-- Agregar Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Agregar FontAwesome -->
    <script src="https://kit.fontawesome.com/a664f1a096.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Torneos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Torneos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Equipos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./views/login.php">Iniciar sesión</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Registrarse</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center">Lista de Juegos</h1>
        
        <?php if (!empty($games)): ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Equipo Local</th>
                        <th>Equipo Visitante</th>
                        <th>Puntos Local</th>
                        <th>Puntos Visitante</th>
                        <th>Resultado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($game['equipoLocal']); ?></td>
                            <td><?php echo htmlspecialchars($game['equipoVisitante']); ?></td>
                            <td><?php echo htmlspecialchars($game['puntoslocal']); ?></td>
                            <td><?php echo htmlspecialchars($game['puntosvisitantes']); ?></td>
                            <td>
                                <?php 
                                    if ($game['puntoslocal'] > $game['puntosvisitantes']) {
                                        echo "<span class='text-success'>Gana Equipo Local</span>";
                                    } elseif ($game['puntosvisitantes'] > $game['puntoslocal']) {
                                        echo "<span class='text-danger'>Gana Equipo Visitante</span>";
                                    } else {
                                        echo "<span class='text-warning'>Empate</span>";
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-center mt-3">
                <a href="generate_pdf.php" class="btn btn-primary">
                    <i class="fas fa-file-pdf"></i> Generar PDF de la Tabla
                </a>
            </div>
        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                No hay juegos disponibles.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
