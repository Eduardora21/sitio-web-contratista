<?php
// ==========================
// dashboard.php
// Panel administrativo principal
// ==========================

// Inicia la sesión para validar acceso
session_start();

// Verifica que el administrador esté autenticado
// (usa 'admin_id' para coincidir con auth.php)
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Conexión a la base de datos
require_once('../config/db.php');

// Consulta para obtener el total de proyectos publicados
$total_proyectos = $pdo->query("SELECT count(*) FROM proyectos")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Guillermo Ramírez</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome (iconos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="../assets/css/admin-styles.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar de navegación -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar shadow">
            <div class="position-sticky pt-4">
                <!-- Encabezado del panel -->
                <div class="px-3 mb-4 text-center">
                    <h5 class="text-warning fw-bold text-uppercase">Panel Administrativo</h5>
                    <hr class="text-secondary">
                </div>
                <!-- Opciones del menú lateral -->
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gestionar_obras.php">
                            <i class="fas fa-tasks me-2"></i> Gestionar Obras
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger fw-bold" href="login.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Contenido principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
            <!-- Encabezado del dashboard -->
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h1 class="h2 fw-bold text-dark">Bienvenido al Panel</h1>
            </div>

            <!-- Tarjeta de estadísticas -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-warning text-dark shadow-sm border-0">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="text-uppercase mb-1 fw-bold">Obras Publicadas</h6>
                                <!-- Muestra el total de proyectos -->
                                <h2 class="display-5 mb-0"><?= $total_proyectos ?></h2>
                            </div>
                            <i class="fas fa-hammer fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección de control de contenido -->
            <div class="p-5 bg-white border rounded-3 shadow-sm text-center">
                <h3>Control de Contenido</h3>
                <p class="text-muted">
                    Utilice el menú lateral o el botón de abajo para editar las obras del contratista.
                </p>
                <a href="gestionar_obras.php" class="btn btn-dark btn-lg px-5 mt-3">Gestionar Proyectos</a>
            </div>
        </main>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
