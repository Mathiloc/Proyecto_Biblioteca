<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado. Por favor, inicie sesión.");
}

require_once '../config/database.php'; 
date_default_timezone_set('America/Lima'); 



try {
    
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'start') {
        
        $id_estudiante = $_POST['id_estudiante'];
        $id_computadora = $_POST['id_computadora'];
        $proposito = $_POST['proposito'] ?? ''; 
        $fecha_hora_inicio = date('Y-m-d H:i:s'); 

        
        $pdo->beginTransaction();

       
        $sql1 = "INSERT INTO sesiones (id_estudiante, id_computadora, fecha_hora_inicio, proposito) VALUES (?, ?, ?, ?)";
        $stmt1 = $pdo->prepare($sql1);
        $stmt1->execute([$id_estudiante, $id_computadora, $fecha_hora_inicio, $proposito]);
        
       
        $sql2 = "UPDATE computadoras SET estado = 'ocupada' WHERE id = ?";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$id_computadora]);

        // Confirmar la transacción
        $pdo->commit();

    } 
    // 2. MANEJO DE FINALIZAR SESIÓN (viene por GET)
    elseif (isset($_GET['action']) && $_GET['action'] == 'end') {
        
        $id_sesion = $_GET['id'];
        $fecha_hora_fin = date('Y-m-d H:i:s'); // Hora actual

        // Usamos una transacción
        $pdo->beginTransaction();

      
        $sql1 = "UPDATE sesiones SET fecha_hora_fin = ? WHERE id = ?";
        $stmt1 = $pdo->prepare($sql1);
        $stmt1->execute([$fecha_hora_fin, $id_sesion]);

       
        $stmt_get_pc = $pdo->prepare("SELECT id_computadora FROM sesiones WHERE id = ?");
        $stmt_get_pc->execute([$id_sesion]);
        $sesion_data = $stmt_get_pc->fetch();
        $id_computadora_liberar = $sesion_data['id_computadora'];
       
        $sql2 = "UPDATE computadoras SET estado = 'disponible' WHERE id = ?";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$id_computadora_liberar]);
        
        // Confirmar la transacción
        $pdo->commit();
    }

} catch (PDOException $e) {
    
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Error en la operación de sesión: " . $e->getMessage();
    die();
}


header("Location: ../views/gestion_sesiones.php");
exit;
?>