<?php
require_once '../config/database.php';

/**
 * Clase Usuario
 * 
 * Representa a un usuario del sistema (personal de la biblioteca).
 * Se encarga de la autenticación y gestión de usuarios.
 */
class Usuario {
    private $conn;
    private $table_name = "usuarios";

    // Propiedades del objeto Usuario
    public $id;
    public $usuario;
    public $password;
    public $nombreCompleto;
    public $rol; // 'admin', 'operador'

    /**
     * Constructor de la clase.
     * 
     * @param PDO $db Conexión a la base de datos.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Verifica las credenciales de un usuario para el login.
     * 
     * @return array|false Los datos del usuario si es válido, o false si no.
     */
    public function login() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE usuario = :usuario LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar y vincular
        $this->usuario = htmlspecialchars(strip_tags($this->usuario));
        $stmt->bindParam(':usuario', $this->usuario);
        
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($this->password, $user['password'])) {
            // Si la contraseña es correcta, devolvemos el array del usuario
            return $user;
        }
        
        return false;
    }
}
?>