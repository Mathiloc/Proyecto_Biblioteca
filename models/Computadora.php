<?php
require_once '../config/database.php';

/**
 * Clase Computadora
 * 
 * Representa una computadora en el sistema.
 * Gestiona las operaciones relacionadas con la tabla `computadoras`.
 */
class Computadora {
    private $conn;
    private $table_name = "computadoras";

    // Propiedades del objeto Computadora
    public $id;
    public $codigoPc;
    public $ubicacion;
    public $estado; // 'disponible', 'ocupada', 'mantenimiento'

    /**
     * Constructor de la clase.
     * 
     * @param PDO $db Conexión a la base de datos.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Método para leer todas las computadoras.
     * 
     * @return PDOStatement El statement con el resultado.
     */
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY codigo_pc ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Método para cambiar el estado de una computadora.
     * 
     * @param int $id El ID de la computadora.
     * @param string $nuevoEstado El nuevo estado a establecer.
     * @return bool Verdadero si se actualizó, falso si no.
     */
    public function cambiarEstado($id, $nuevoEstado) {
        $query = "UPDATE " . $this->table_name . " SET estado = :estado WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar y vincular
        $id = htmlspecialchars(strip_tags($id));
        $nuevoEstado = htmlspecialchars(strip_tags($nuevoEstado));
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':estado', $nuevoEstado);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Método para crear una nueva computadora.
     * 
     * @return bool Verdadero si se creó, falso si no.
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (codigo_pc, ubicacion, estado) VALUES (:codigoPc, :ubicacion, :estado)";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->codigoPc = htmlspecialchars(strip_tags($this->codigoPc));
        $this->ubicacion = htmlspecialchars(strip_tags($this->ubicacion));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        // Vincular parámetros
        $stmt->bindParam(":codigoPc", $this->codigoPc);
        $stmt->bindParam(":ubicacion", $this->ubicacion);
        $stmt->bindParam(":estado", $this->estado);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Método para actualizar una computadora existente.
     * 
     * @return bool Verdadero si se actualizó, falso si no.
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET codigo_pc = :codigoPc, ubicacion = :ubicacion, estado = :estado WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->codigoPc = htmlspecialchars(strip_tags($this->codigoPc));
        $this->ubicacion = htmlspecialchars(strip_tags($this->ubicacion));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        // Vincular parámetros
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":codigoPc", $this->codigoPc);
        $stmt->bindParam(":ubicacion", $this->ubicacion);
        $stmt->bindParam(":estado", $this->estado);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Método para eliminar una computadora.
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

    /**
     * Método para contar computadoras por estado.
     * 
     * @param string $estado El estado por el cual filtrar.
     * @return int El número de computadoras en ese estado.
     */
    public function countByEstado($estado) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE estado = :estado";
        $stmt = $this->conn->prepare($query);
        $estado = htmlspecialchars(strip_tags($estado));
        $stmt->bindParam(":estado", $estado);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>