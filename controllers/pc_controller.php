<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado. Por favor, inicie sesión.");
}

require_once '../config/database.php'; 


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    
    $codigo_pc = $_POST['codigo_pc'];
    $ubicacion = $_POST['ubicacion'];
    $estado = $_POST['estado'];
    $action = $_POST['action'];

    try {
        if ($action == 'create') {
            
            $sql = "INSERT INTO computadoras (codigo_pc, ubicacion, estado) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$codigo_pc, $ubicacion, $estado]);
            
        } elseif ($action == 'update') {
            
            $id = $_POST['id'];
            $sql = "UPDATE computadoras SET codigo_pc = ?, ubicacion = ?, estado = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$codigo_pc, $ubicacion, $estado, $id]);
        }
        
    } catch (PDOException $e) {
        echo "Error al guardar computadora: " . $e->getMessage();
        die();
    }

} 

elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    
    $id = $_GET['id'];
    
    try {
        $sql = "DELETE FROM computadoras WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
    } catch (PDOException $e) {
        
        echo "Error al eliminar computadora: " . $e->getMessage();
        die();
    }
}

// REDIRIGIR DE VUELTA
header("Location: ../views/gestion_computadoras.php");
exit;
?>