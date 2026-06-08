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
 * Verifica si el usuario es organizador y si la sesión del organizador está activa.
 * Si no se cumplen estas condiciones, redirige al usuario a la página de inicio de sesión.
 */
if (!isset($_SESSION['Organizador']) || !isset($_SESSION['usuario_organizador'])) {
    header('Location: ../login.php');
    exit();
}
?>
<div class="container mt-5">
    <h1 class="text-center display-4">Dashboard del Organizador</h1>
    <p class="text-center lead">Gestiona todos los aspectos de tus torneos y equipos desde un único lugar.</p>
    
    <!-- Grid para organizar las opciones -->
    <div class="row row-cols-1 row-cols-md-3 g-4 mt-4">
        <!-- Tarjeta Gestionar Torneos -->
        <div class="col">
            <div class="card text-center shadow border-0">
                <div class="card-body">
                    <i class="fas fa-trophy fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Gestionar Torneos</h5>
                    <p class="card-text">Crea, edita y administra los torneos de manera eficiente.</p>
                    <a href="tournaments.php" class="btn btn-primary">Ir</a>
                </div>
            </div>
        </div>
        <!-- Tarjeta Capturar Resultados -->
        <div class="col">
            <div class="card text-center shadow border-0">
                <div class="card-body">
                    <i class="fas fa-medal fa-3x text-secondary mb-3"></i>
                    <h5 class="card-title">Estadisticas Jugadores</h5>
                    <p class="card-text">Visualiza las Estadisticas Jugadores</p>
                    <a href="playersStats.php" class="btn btn-secondary">Ir</a>
                </div>
            </div>
        </div>
        <!-- Tarjeta Gestionar Grupos -->
        <div class="col">
            <div class="card text-center shadow border-0">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Estadisticas Equipos</h5>
                    <p class="card-text">Visualiza las Estadisticas Equipos</p>
                    <a href="results.php" class="btn btn-success">Ir</a>
                </div>
            </div>
        </div>
</div>

<?php
    include_once('./template/footer.php');
?>
