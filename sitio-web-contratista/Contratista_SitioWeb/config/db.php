<?php
// ==========================
// db.php
// Archivo de conexión a la base de datos con PDO
// ==========================

// Parámetros de conexión
$host    = "db";                     // Nombre del host (Docker service o servidor)
$db      = "sistema_constructor";    // Nombre de la base de datos
$user    = "root";                   // Usuario de la base de datos
$pass    = "Admin.2026";             // Contraseña del usuario
$charset = 'utf8mb4';                // Codificación de caracteres

// DSN (Data Source Name) para PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones de configuración para PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Modo de errores: lanza excepciones
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Modo de fetch: devuelve arrays asociativos
];

try {
    // Crear instancia de PDO con los parámetros definidos
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Si ocurre un error, se detiene la ejecución mostrando el mensaje
    die("Error: " . $e->getMessage());
}



