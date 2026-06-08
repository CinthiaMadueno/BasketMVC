<?php
/**
 * Incluye el encabezado de la plantilla en el script actual.
 * 
 * Este archivo es responsable de cargar la parte superior de la interfaz
 * de usuario, que puede incluir elementos como el menú de navegación,
 * el título de la página y otros componentes comunes a todas las páginas.
 */

// Incluir el encabezado de la plantilla
require_once('./template/header.php');
?>

<div class="container mt-5" id="usuarios">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-users"></i>Gestión de Usuarios</h2>
        <a href="addUser.php" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Agregar Usuario
        </a>
    </div>

    <div>
        <?php
            session_start();
            // Verificar si el usuario es administrador
            if (!isset($_SESSION['Administrador'])) {
                // Si no es administrador, redirigir al login
                header('Location: ../login.php');
                exit();
            }
            require_once('../../controllers/usersController.php');
            $controller = new UsersController();

            $usuarios = $controller->showUsers();

            if (isset($_SESSION['success'])) {
                echo "<div class='alert alert-success'>" . $_SESSION['success'] . "</div>";
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
                unset($_SESSION['error']);
            }
        ?>

        <?php if (!empty($usuarios)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Nombre</th>
                        <th><i class="fas fa-envelope me-2"></i>Email</th>
                        <th><i class="fas fa-id-badge me-2"></i>Rol</th>
                        <th><i class="fas fa-cogs"></i>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                            <td><?= htmlspecialchars($usuario['correo']) ?></td>
                            <td><?= htmlspecialchars($usuario['rol']) ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="consultUser.php?id=<?= $usuario['idUsuario'] ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-list"></i>
                                    </a>
                                    <a href="editUser.php?id=<?= $usuario['idUsuario'] ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="../../controllers/usersController.php" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.');">
                                        <input type="hidden" name="action" value="deleteUser">
                                        <input type="hidden" name="id" value="<?= $usuario['idUsuario'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">No hay usuarios disponibles.</div>
        <?php endif; ?>
    </div>
</div>

<?php
    include_once('./template/footer.php');
?>
