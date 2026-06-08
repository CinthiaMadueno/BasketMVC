<?php

// Verifica si BASE_PATH ya está definida antes de definirla
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__) . '/');
}

// Incluir la configuración de la base de datos
require_once BASE_PATH . 'config/DataBase.php';

/**
 * Clase StandingModel
 * 
 * Modelo para gestionar los standings (clasificaciones) de los torneos.
 * Proporciona métodos para interactuar con la base de datos relacionada con los standings.
 */
class StandingModel
{
    private $PDO;

    /**
     * Constructor de la clase StandingModel.
     * 
     * Inicializa la conexión a la base de datos.
     * 
     * @param mixed $db Parámetro de conexión a la base de datos (no se utiliza en este contexto).
     */
    public function __construct($db)
    {
        $conection = new DataBase();
        $this->PDO = $conection->connect();
    }

    // Aquí se pueden agregar métodos para gestionar los standings en el futuro.
}
?>