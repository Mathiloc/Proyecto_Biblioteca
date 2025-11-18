<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado. Por favor, inicie sesión.");
}

require_once '../config/database.php'; 
require_once '../models/Computadora.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $computadora = new Computadora($pdo);
    $computadora->codigoPc = $_POST['codigo_pc'];
    $computadora->ubicacion = $_POST['ubicacion'];
    $computadora->estado = $_POST['estado'];
    $action = $_POST['action'];

    try {
        if ($action == 'create') {
            if (!$computadora->create()) {
                throw new Exception("Error al crear computadora.");
            }
            
        } elseif ($action == 'update') {
            
            $computadora->id = $_POST['id'];
            if (!$computadora->update()) {
                throw new Exception("Error al actualizar computadora.");
            }
        }
        
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        die();
    }

} 

elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    
    $computadora = new Computadora($pdo);
    $computadora->id = $_GET['id'];
    
    try {
        if (!$computadora->delete()) {
            throw new Exception("Error al eliminar computadora.");
        }
        
    } catch (Exception $e) {
        
        echo "Error: " . $e->getMessage();
        die();
    }
}

// REDIRIGIR DE VUELTA
header("Location: ../views/gestion_computadoras.php");
exit;
?>