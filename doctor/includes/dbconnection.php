<?php
// --- Config ---
// Aseguramos que DB_HOST esté definido y tenga la IP local
define('DB_HOST', '127.0.0.1'); 
// Puerto de XAMPP, 3306.
define('DB_PORT', 3306);
// EL NOMBRE DE LA BASE DE DATOS CORRECTO (confirmado en phpMyAdmin)
define('DB_NAME', 'integracionsistemas');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- Conexión PDO ---
try {
 $dsn = "mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";charset=utf8mb4";
 $dbh = new PDO($dsn, DB_USER, DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
 ]);
} catch (PDOException $e) {
 exit("Error de Conexión a la BD: " . $e->getMessage());
}