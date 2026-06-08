<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir el modelo de grupos
require_once BASE_PATH . 'models/groupModel.php';

/**
 * Clase GroupsController
 * 
 * Controlador para gestionar los grupos en un torneo.
 * Proporciona métodos para crear, obtener, editar y eliminar grupos.
 */
class GroupsController {
    private $model;

    /**
     * Constructor de la clase GroupsController.
     * 
     * Inicializa una instancia del modelo GroupModel.
     */
    public function __construct() {
        $this->model = new GroupModel();
    }

    /**
     * Crea un nuevo grupo.
     * 
     * @param array $data Datos del grupo a crear.
     * @return mixed Resultado de la operación de creación del grupo.
     */
    public function createGroup($data) {
        // Llamar al método del modelo para insertar el grupo, pasando el arreglo de datos
        return $this->model->addGroup($data);
    }    

    /**
     * Obtiene los grupos asociados a un torneo específico.
     * 
     * @param int $idTorneo El ID del torneo del cual se desean obtener los grupos.
     * @return array Resultado de la consulta de grupos.
     */
    public function getGroupsByTournament($idTorneo) {
        return $this->model->getGroupsByTournament($idTorneo);
    }

    /**
     * Obtiene un grupo específico por su ID.
     * 
     * @param int $idGrupo El ID del grupo que se desea obtener.
     * @return mixed Resultado de la consulta del grupo.
     */
    public function getGroupById($idGrupo) {
        return $this->model->getGroupById($idGrupo);
    }

    /**
     * Edita un grupo existente.
     * 
     * @param int $idGrupo El ID del grupo a editar.
     * @param array $data Nuevos datos del grupo.
     * @return mixed Resultado de la operación de edición del grupo.
     */
    public function editGroup($idGrupo, $data) {
        return $this->model->updateGroup($idGrupo, $data);
    }

    /**
     * Elimina un grupo específico.
     * 
     * @param int $idGrupo El ID del grupo a eliminar.
     * @param int $idTorneo El ID del torneo al que pertenece el grupo.
     */
    public function deleteGroup($idGrupo, $idTorneo) {
        // Llamar al método del modelo para eliminar el grupo
        if ($this->model->deleteGroup($idGrupo)) {
            $_SESSION['success'] = "Grupo eliminado con éxito.";
        } else {
            $_SESSION['error'] = "Error al eliminar el Grupo.";
        }
    
        // Redirigir a la página de grupos del torneo correspondiente
        header('Location: ../views/organizerViews/groups.php?idTorneo=' . htmlspecialchars($idTorneo));
        exit();
    }

    /**
     * Obtiene las categorías asociadas a un torneo específico.
     * 
     * @param int $idTorneo El ID del torneo del cual se desean obtener las categorías.
     * @return array Resultado de la consulta de categorías.
     */
    public function getCategoriesByTournament($idTorneo) {
        $groupsModel = new GroupModel();
        return $groupsModel->getCategoriesByTournament($idTorneo);
    }
}

// Manejo de la solicitud POST para eliminar un grupo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'deleteGroup') {
    session_start();
    $controller = new GroupsController();

    // Capturar el idGrupo e idTorneo desde el formulario
    $idGrupo = $_POST['idGrupo'];
    $idTorneo = $_POST['idTorneo'];

    // Llamar al método para eliminar el grupo
    $controller->deleteGroup($idGrupo, $idTorneo); // Pasar ambos parámetros
}

?>
