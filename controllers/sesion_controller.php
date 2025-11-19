<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado. Por favor, inicie sesión.");
}

require_once '../config/database.php'; 
require_once '../models/Sesion.php';
date_default_timezone_set('America/Lima'); 



try {
    $sesionModel = new Sesion($pdo);
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'start') {
        
        $sesionModel->idEstudiante = $_POST['id_estudiante'];
        $sesionModel->idComputadora = $_POST['id_computadora'];
        $sesionModel->proposito = $_POST['proposito'] ?? ''; 
        $sesionModel->fechaHoraInicio = date('Y-m-d H:i:s'); 

        if (!$sesionModel->iniciar()) {
            throw new Exception("Error al iniciar la sesión.");
        }

    } 
    // 2. MANEJO DE FINALIZAR SESIÓN (viene por GET)
    elseif (isset($_GET['action']) && $_GET['action'] == 'end') {
        
        $sesionModel->id = $_GET['id'];
        $sesionModel->fechaHoraFin = date('Y-m-d H:i:s'); // Hora actual

        if (!$sesionModel->finalizar()) {
            throw new Exception("Error al finalizar la sesión.");
        }
    }

} catch (Exception $e) {
    echo "Error en la operación de sesión: " . $e->getMessage();
    die();
}


header("Location: ../views/gestion_sesiones.php");
exit;
?>