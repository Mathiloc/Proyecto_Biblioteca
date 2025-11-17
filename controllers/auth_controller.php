<?php
session_start();


require_once '../config/database.php'; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $usuario = $_POST['usuario'];
    $password_ingresada = $_POST['password'];

    try {
        
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch();

      
        if ($user && password_verify($password_ingresada, $user['password'])) {
            
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_usuario'] = $user['usuario'];
            $_SESSION['user_nombre'] = $user['nombre_completo'];
            $_SESSION['user_rol'] = $user['rol'];
            
            
            header("Location: ../views/dashboard.php");
            exit;
            

        } else {
            
            $_SESSION['error_message'] = "Usuario o contraseña incorrectos.";
            header("Location: ../login.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error en la base de datos: " . $e->getMessage();
        header("Location: ../login.php");
        exit;
    }
    
} else {
    
    header("Location: ../login.php");
    exit;
}
?>