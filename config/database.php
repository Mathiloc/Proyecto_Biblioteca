
<?php

$host = 'localhost';
$db_name = 'biblioteca'; 
$username = 'root';
$password = '';


try {
    $dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    
    die("¡Error de conexión! No se pudo conectar a la base de datos '$db_name': " . $e->getMessage());
}

