

<?php
// Iniciar la sesión
session_start();


require_once 'config/database.php';

echo "<h1>¡Conexión Exitosa!</h1>";
echo "<p>Estás conectado a la base de datos: <strong>biblioteca_db</strong></p>";


try {
    // Preparamos la consulta SQL
    $stmt = $pdo->prepare("SELECT * FROM usuarios");
    
   
    $stmt->execute();
    
    
    $usuarios = $stmt->fetchAll();
    
    echo "<h2>Usuarios en el sistema:</h2>";
    echo "<ul>";
    foreach ($usuarios as $usuario) {
        
        echo "<li>" . htmlspecialchars($usuario['nombre_completo']) . " (" . htmlspecialchars($usuario['rol']) . ")</li>";
    }
    echo "</ul>";

} catch (PDOException $e) {
    echo "Error al consultar usuarios: " . $e->getMessage();
}

?>