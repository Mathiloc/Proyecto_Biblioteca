<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado.");
}

require_once '../config/database.php';
date_default_timezone_set('America/Lima');

try {
    //  REPORTAR NUEVA INCIDENCIA (POST)
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'create') {
        
        $id_computadora = $_POST['id_computadora'];
        $descripcion = $_POST['descripcion'];
        $id_usuario = $_SESSION['user_id']; // El usuario que está logueado
        $fecha = date('Y-m-d H:i:s');

        $pdo->beginTransaction();

        //  Crear el registro en incidencias
        $sql = "INSERT INTO incidencias (id_computadora, id_usuario_reporta, descripcion, fecha_hora_reporte, estado) 
                VALUES (?, ?, ?, ?, 'pendiente')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_computadora, $id_usuario, $descripcion, $fecha]);

        
        $sqlPC = "UPDATE computadoras SET estado = 'mantenimiento' WHERE id = ?";
        $stmtPC = $pdo->prepare($sqlPC);
        $stmtPC->execute([$id_computadora]);

        $pdo->commit();

    } 
 
    elseif (isset($_GET['action']) && $_GET['action'] == 'resolve') {
        
        $id_incidencia = $_GET['id'];
        
        $pdo->beginTransaction();

        
        $sql = "UPDATE incidencias SET estado = 'resuelta' WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_incidencia]);

        
        $stmtGet = $pdo->prepare("SELECT id_computadora FROM incidencias WHERE id = ?");
        $stmtGet->execute([$id_incidencia]);
        $pc = $stmtGet->fetch();

        if ($pc) {
            $sqlPC = "UPDATE computadoras SET estado = 'disponible' WHERE id = ?";
            $stmtPC = $pdo->prepare($sqlPC);
            $stmtPC->execute([$pc['id_computadora']]);
        }

        $pdo->commit();
    }

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die("Error: " . $e->getMessage());
}


header("Location: ../views/reportes.php");
exit;
?>