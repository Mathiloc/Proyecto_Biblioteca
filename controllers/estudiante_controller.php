<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado. Por favor, inicie sesión.");
}

require_once '../config/database.php'; // Conexión a la BD
require_once '../models/Estudiante.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $estudiante = new Estudiante($pdo);
    $estudiante->codigo = $_POST['codigo'];
    $estudiante->nombres = $_POST['nombres'];
    $estudiante->apellidos = $_POST['apellidos'];
    $estudiante->carrera = $_POST['carrera'];
    $action = $_POST['action'];

    try {
        if ($action == 'create') {
            if ($estudiante->create()) {
                // Éxito
            } else {
                echo "Error al crear estudiante.";
                die();
            }
            
        } elseif ($action == 'update') {
           
            $estudiante->id = $_POST['id']; 
            if ($estudiante->update()) {
                // Éxito
            } else {
                echo "Error al actualizar estudiante.";
                die();
            }
        }
        
    } catch (PDOException $e) {
        
        echo "Error en la base de datos: " . $e->getMessage();
       
        die();
    }

} 

elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    
    $estudiante = new Estudiante($pdo);
    $estudiante->id = $_GET['id']; 
    
    try {
        if ($estudiante->delete()) {
            // Éxito
        } else {
            echo "Error al eliminar estudiante.";
            die();
        }
        
    } catch (PDOException $e) {
       
        echo "Error en la base de datos: " . $e->getMessage();
        
        die();
    }
}



header("Location: ../views/gestion_estudiantes.php");
exit;
?>