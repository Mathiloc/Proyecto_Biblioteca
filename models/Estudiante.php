<?php
require_once '../config/database.php';

/**
 * Clase Estudiante
 * 
 * Representa a un estudiante en el sistema.
 * Se encarga de las operaciones CRUD para la tabla `estudiantes`.
 */
class Estudiante {
    private $conn;
    private $table_name = "estudiantes";

    // Propiedades del objeto Estudiante (en camelCase)
    public $id;
    public $codigo;
    public $nombres;
    public $apellidos;
    public $carrera;

    /**
     * Constructor de la clase.
     * 
     * @param PDO $db Conexión a la base de datos.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Método para leer todos los estudiantes.
     * 
     * @return PDOStatement El statement con el resultado.
     */
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY apellidos ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Método para crear un nuevo estudiante.
     * 
     * @return bool Verdadero si se creó, falso si no.
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (codigo, nombres, apellidos, carrera) VALUES (:codigo, :nombres, :apellidos, :carrera)";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->codigo = htmlspecialchars(strip_tags($this->codigo));
        $this->nombres = htmlspecialchars(strip_tags($this->nombres));
        $this->apellidos = htmlspecialchars(strip_tags($this->apellidos));
        $this->carrera = htmlspecialchars(strip_tags($this->carrera));

        // Vincular parámetros
        $stmt->bindParam(":codigo", $this->codigo);
        $stmt->bindParam(":nombres", $this->nombres);
        $stmt->bindParam(":apellidos", $this->apellidos);
        $stmt->bindParam(":carrera", $this->carrera);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Método para actualizar un estudiante existente.
     * 
     * @return bool Verdadero si se actualizó, falso si no.
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET codigo = :codigo, nombres = :nombres, apellidos = :apellidos, carrera = :carrera WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->codigo = htmlspecialchars(strip_tags($this->codigo));
        $this->nombres = htmlspecialchars(strip_tags($this->nombres));
        $this->apellidos = htmlspecialchars(strip_tags($this->apellidos));
        $this->carrera = htmlspecialchars(strip_tags($this->carrera));

        // Vincular parámetros
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":codigo", $this->codigo);
        $stmt->bindParam(":nombres", $this->nombres);
        $stmt->bindParam(":apellidos", $this->apellidos);
        $stmt->bindParam(":carrera", $this->carrera);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Método para eliminar un estudiante.
     * 
     * @return bool Verdadero si se eliminó, falso si no.
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar ID
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Vincular ID
        $stmt->bindParam(1, $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>