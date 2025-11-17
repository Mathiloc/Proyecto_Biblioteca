<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado. Por favor, inicie sesión.");
}

require_once '../config/database.php'; // Conexión a la BD


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
   
    $codigo = $_POST['codigo'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $carrera = $_POST['carrera'];
    $action = $_POST['action'];

    try {
        if ($action == 'create') {
           
            $sql = "INSERT INTO estudiantes (codigo, nombres, apellidos, carrera) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$codigo, $nombres, $apellidos, $carrera]);
            
        } elseif ($action == 'update') {
           
            $id = $_POST['id']; 
            $sql = "UPDATE estudiantes SET codigo = ?, nombres = ?, apellidos = ?, carrera = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$codigo, $nombres, $apellidos, $carrera, $id]);
        }
        
    } catch (PDOException $e) {
        
        echo "Error al guardar estudiante: " . $e->getMessage();
       
        die();
    }

} 

elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    
    
    $id = $_GET['id']; 
    
    try {
        $sql = "DELETE FROM estudiantes WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
    } catch (PDOException $e) {
       
        echo "Error al eliminar estudiante: " . $e->getMessage();
        
        die();
    }
}



header("Location: ../views/gestion_estudiantes.php");
exit;
?>