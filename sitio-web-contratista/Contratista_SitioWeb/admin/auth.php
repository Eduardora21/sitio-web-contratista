<?php
// ==========================
// auth.php
// Script de autenticación para administradores
// ==========================

// Inicia la sesión para manejar variables de sesión
session_start();

// Incluye la configuración de conexión a la base de datos
require_once('../config/db.php');

// Verifica que la petición se haya hecho mediante POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Obtiene los datos enviados desde el formulario
    $usuario  = $_POST['usuario'];
    $password = $_POST['password'];

    // Prepara la consulta para buscar al administrador por usuario
    $stmt = $pdo->prepare("SELECT * FROM administradores WHERE usuario = ?");
    $stmt->execute([$usuario]);

    // Recupera el registro del administrador (si existe)
    $admin = $stmt->fetch();

    // Verifica credenciales: usuario encontrado y contraseña coincide
    if ($admin && $password == $admin['password']) {
        // Guarda el ID del administrador en la sesión
        $_SESSION['admin_id'] = $admin['id'];

        // Redirige al dashboard si la autenticación es correcta
        header("Location: dashboard.php");
        exit();
    } else {
        // Si falla la autenticación, redirige al login con error
        header("Location: login.php?error=1");
        exit();
    }
}
?>
