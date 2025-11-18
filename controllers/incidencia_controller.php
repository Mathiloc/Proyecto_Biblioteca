<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado.");
}

require_once '../config/database.php';
require_once '../models/Incidencia.php';
date_default_timezone_set('America/Lima');

try {
    $incidenciaModel = new Incidencia($pdo);

    //  REPORTAR NUEVA INCIDENCIA (POST)
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'create') {
        
        $incidenciaModel->idComputadora = $_POST['id_computadora'];
        $incidenciaModel->descripcion = $_POST['descripcion'];
        $incidenciaModel->idUsuarioReporta = $_SESSION['user_id']; // El usuario que está logueado
        $incidenciaModel->fechaHoraReporte = date('Y-m-d H:i:s');

        if (!$incidenciaModel->reportar()) {
            throw new Exception("Error al reportar la incidencia.");
        }

    } 
 
    elseif (isset($_GET['action']) && $_GET['action'] == 'resolve') {
        
        $incidenciaModel->id = $_GET['id'];
        
        if (!$incidenciaModel->resolver()) {
            throw new Exception("Error al resolver la incidencia.");
        }
    }

} catch (Exception $e) { // Cambiado a Exception para capturar errores del modelo
    die("Error: " . $e->getMessage());
}


header("Location: ../views/reportes.php");
exit;
?>