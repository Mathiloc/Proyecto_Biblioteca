<?php
require_once '../config/database.php';

/**
 * Clase Sesion
 * 
 * Gestiona las sesiones de uso de las computadoras por parte de los estudiantes.
 */
class Sesion {
    private $conn;
    private $table_name = "sesiones";

    // Propiedades del objeto Sesion
    public $id;
    public $idEstudiante;
    public $idComputadora;
    public $fechaHoraInicio;
    public $fechaHoraFin;
    public $proposito;

    /**
     * Constructor de la clase.
     * 
     * @param PDO $db Conexión a la base de datos.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Inicia una nueva sesión de uso.
     * 
     * @return bool Verdadero si la transacción fue exitosa, falso si no.
     */
    public function iniciar() {
        $this->conn->beginTransaction();

        try {
            // 1. Insertar la nueva sesión
            $querySesion = "INSERT INTO " . $this->table_name . " (id_estudiante, id_computadora, fecha_hora_inicio, proposito) VALUES (:idEstudiante, :idComputadora, :fechaHoraInicio, :proposito)";
            
            $stmtSesion = $this->conn->prepare($querySesion);

            // Limpiar y vincular datos
            $this->idEstudiante = htmlspecialchars(strip_tags($this->idEstudiante));
            $this->idComputadora = htmlspecialchars(strip_tags($this->idComputadora));
            $this->fechaHoraInicio = htmlspecialchars(strip_tags($this->fechaHoraInicio));
            $this->proposito = htmlspecialchars(strip_tags($this->proposito));

            $stmtSesion->bindParam(":idEstudiante", $this->idEstudiante);
            $stmtSesion->bindParam(":idComputadora", $this->idComputadora);
            $stmtSesion->bindParam(":fechaHoraInicio", $this->fechaHoraInicio);
            $stmtSesion->bindParam(":proposito", $this->proposito);
            
            $stmtSesion->execute();

            // 2. Actualizar el estado de la computadora a 'ocupada'
            $queryPc = "UPDATE computadoras SET estado = 'ocupada' WHERE id = :idComputadora";
            $stmtPc = $this->conn->prepare($queryPc);
            $stmtPc->bindParam(":idComputadora", $this->idComputadora);
            $stmtPc->execute();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            // Opcional: registrar el error $e->getMessage()
            return false;
        }
    }

    /**
     * Finaliza una sesión existente.
     * 
     * @return bool Verdadero si la transacción fue exitosa, falso si no.
     */
    public function finalizar() {
        $this->conn->beginTransaction();

        try {
            // 1. Actualizar la hora de fin de la sesión
            $querySesion = "UPDATE " . $this->table_name . " SET fecha_hora_fin = :fechaHoraFin WHERE id = :id";
            
            $stmtSesion = $this->conn->prepare($querySesion);

            // Limpiar y vincular
            $this->id = htmlspecialchars(strip_tags($this->id));
            $this->fechaHoraFin = htmlspecialchars(strip_tags($this->fechaHoraFin));

            $stmtSesion->bindParam(":id", $this->id);
            $stmtSesion->bindParam(":fechaHoraFin", $this->fechaHoraFin);
            $stmtSesion->execute();

            // 2. Obtener el ID de la computadora para liberarla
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