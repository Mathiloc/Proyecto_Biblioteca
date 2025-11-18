<?php
require_once '../config/database.php';

/**
 * Clase Incidencia
 * 
 * Gestiona las incidencias o fallas reportadas en las computadoras.
 */
class Incidencia {
    private $conn;
    private $table_name = "incidencias";

    // Propiedades del objeto Incidencia
    public $id;
    public $idComputadora;
    public $idUsuarioReporta;
    public $descripcion;
    public $fechaHoraReporte;
    public $estado; // 'pendiente', 'resuelta'

    /**
     * Constructor de la clase.
     * 
     * @param PDO $db Conexión a la base de datos.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Crea un nuevo reporte de incidencia.
     * 
     * @return bool Verdadero si la transacción fue exitosa, falso si no.
     */
    public function reportar() {
        $this->conn->beginTransaction();

        try {
            // 1. Insertar la nueva incidencia
            $queryIncidencia = "INSERT INTO " . $this->table_name . " (id_computadora, id_usuario_reporta, descripcion, fecha_hora_reporte, estado) VALUES (:idComputadora, :idUsuarioReporta, :descripcion, :fechaHoraReporte, 'pendiente')";
            
            $stmtIncidencia = $this->conn->prepare($queryIncidencia);

            // Limpiar y vincular datos
            $this->idComputadora = htmlspecialchars(strip_tags($this->idComputadora));
            $this->idUsuarioReporta = htmlspecialchars(strip_tags($this->idUsuarioReporta));
            $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
            $this->fechaHoraReporte = htmlspecialchars(strip_tags($this->fechaHoraReporte));

            $stmtIncidencia->bindParam(":idComputadora", $this->idComputadora);
            $stmtIncidencia->bindParam(":idUsuarioReporta", $this->idUsuarioReporta);
            $stmtIncidencia->bindParam(":descripcion", $this->descripcion);
            $stmtIncidencia->bindParam(":fechaHoraReporte", $this->fechaHoraReporte);
            
            $stmtIncidencia->execute();

            // 2. Actualizar el estado de la computadora a 'mantenimiento'
            $queryPc = "UPDATE computadoras SET estado = 'mantenimiento' WHERE id = :idComputadora";
            $stmtPc = $this->conn->prepare($queryPc);
            $stmtPc->bindParam(":idComputadora", $this->idComputadora);
            $stmtPc->execute();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    /**
     * Marca una incidencia como resuelta.
     * 
     * @return bool Verdadero si la transacción fue exitosa, falso si no.
     */
    public function resolver() {
        $this->conn->beginTransaction();

        try {
            // 1. Actualizar el estado de la incidencia a 'resuelta'
            $queryIncidencia = "UPDATE " . $this->table_name . " SET estado = 'resuelta' WHERE id = :id";
            
            $stmtIncidencia = $this->conn->prepare($queryIncidencia);
            $this->id = htmlspecialchars(strip_tags($this->id));
            $stmtIncidencia->bindParam(":id", $this->id);
            $stmtIncidencia->execute();

            // 2. Obtener el ID de la computadora para ponerla disponible
            $queryGetPc = "SELECT id_computadora FROM " . $this->table_name . " WHERE id = :id";
            $stmtGetPc = $this->conn->prepare($queryGetPc);
            $stmtGetPc->bindParam(":id", $this->id);
            $stmtGetPc->execute();
            $row = $stmtGetPc->fetch(PDO::FETCH_ASSOC);
            $idComputadoraLiberar = $row['id_computadora'];

            // 3. Actualizar el estado de la computadora a 'disponible'
            $queryPc = "UPDATE computadoras SET estado = 'disponible' WHERE id = :idComputadora";
            $stmtPc = $this->conn->prepare($queryPc);
            $stmtPc->bindParam(":idComputadora", $idComputadoraLiberar);
            $stmtPc->execute();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>