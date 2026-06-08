<?php
/**
 * Clase que maneja la conexión a la base de datos utilizando PDO.
 * 
 * Esta clase proporciona la conexión a la base de datos MySQL utilizando PDO
 * y maneja los posibles errores de conexión mediante excepciones.
 */
class DataBase {
    
    /**
     * @var string $host Dirección del servidor de base de datos.
     */
    private $host = "localhost";

    /**
     * @var string $dbname Nombre de la base de datos.
     */
    private $dbname = "nombre_bd";

    /**
     * @var string $username Nombre de usuario para la base de datos.
     */
    private $username = "tu_usuario";

    /**
     * @var string $password Contraseña para la base de datos.
     */
    private $password = "tu_contraseña";

    /**
     * @var PDO $PDO Objeto PDO para la conexión con la base de datos.
     */
    private $PDO;
    

    /**
     * Establece la conexión con la base de datos MySQL utilizando PDO.
     * 
     * Este método intenta conectar con la base de datos utilizando los parámetros
     * de host, nombre de base de datos, usuario y contraseña. Si la conexión es exitosa,
     * devuelve el objeto PDO, si no, lanza una excepción con el error de conexión.
     * 
     * @return PDO Devuelve el objeto PDO si la conexión es exitosa.
     * @throws Exception Lanza una excepción si la conexión falla.
     */
    public function connect() {
        try {
            // Intentar crear una conexión PDO
            $this->PDO = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->username, $this->password);
            $this->PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Manejo de errores por excepción
            return $this->PDO; // Si todo va bien, retornar el objeto PDO
        } catch (PDOException $e) {
            // Lanzar una excepción si la conexión falla
            throw new Exception("Error de conexión: " . $e->getMessage());
        }
    }
}
?>