<?php
// Escribe la contraseña que quieres usar aquí
$contrasena = "admin";

$hash_generado = password_hash($contrasena, PASSWORD_DEFAULT);

echo "¡Copia y pega esto en la columna 'password' de phpMyAdmin!";
echo "<br><br>";
echo "<strong>" . $hash_generado . "</strong>";
?>