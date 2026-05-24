<?php
// inicia el motor de sesiones de Persistencia web y gestión de usuario 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Datos de conexión al SERVIDOR MySQL (XAMPP por defecto)
$host = 'localhost';
$db   = 'sistema_web';
$user = 'root';
$pass = '';

try {
    // Establecimiento de la conexión mediante PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

    // configuraPDO para Manejo de errores mediante excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {

// Si la conexión falla, se detiene el proceso (Seguridad en Cloud)
    die("Error de conexión: " . $e->getMessage());
}
