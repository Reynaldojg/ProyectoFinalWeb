<?php
// Conexión a la base de datos utilizando PDO

$host = "localhost";      // Cambiar si usas hosting
$dbname = "libreria";     // Nombre de tu base de datos
$port = 3307;
$user = "root";           // Usuario de MySQL
$pass = "123456";               // Contraseña (si tienes)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
