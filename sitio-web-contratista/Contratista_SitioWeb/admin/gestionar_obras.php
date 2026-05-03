<?php
// ==========================
// gestionar_obras.php
// Página para listar, editar y eliminar proyectos/obras
// ==========================

// 1. Configuración de límites y errores (para subida de archivos)
ini_set('upload_max_filesize', '20M');
ini_set('post_max_size', '20M');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Control de sesión (activar cuando el login esté funcionando correctamente)
session_start();
/*
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
*/

// Conexión a la base de datos
require_once('../config/db.php');

// 3. Lógica para eliminar proyectos
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM proyectos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: gestionar_obras.php?msg=eliminado");
    exit();
}

// 4. Obtener todas las obras ordenadas por ID descendente
$stmt = $pdo->query("SELECT id, nombre, descripcion, imagen_url FROM proyectos ORDER BY id DESC");
$obras = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Obras | Guillermo Ramírez</title>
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
        <nav class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="position-sticky pt-4">
                <!-- Encabezado del panel -->
                <div class="px-3 mb-4 text-center">
                    <h5 class="text-warning fw-bold text-uppercase">Panel Contratista</h5>
                    <hr class="text-secondary">
                </div>
                <!-- Opciones del menú lateral -->
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="gestionar_obras.php">
                            <i class="fas fa-tasks me-2"></i> Gestionar Obras
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger" href="login.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Contenido principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
            <!-- Encabezado de la sección -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Gestión de Proyectos</h2>
                <a href="subir_obra.php" class="btn btn-warning px-4 fw-bold shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> AGREGAR NUEVA OBRA
                </a>
            </div>

            <!-- Alertas dinámicas según operación realizada -->
            <?php if (isset($_GET['msg'])): ?>
                <?php 
                    // Definimos mensaje y estilo según el caso
                    $mensaje = "";
                    $clase = "alert-success"; // Verde por defecto
                    
                    switch($_GET['msg']) {
                        case 'creado':
                            $mensaje = '<i class="fas fa-plus-circle me-2"></i> ¡Proyecto publicado con éxito!';
                            break;
                        case 'editado':
                            $mensaje = '<i class="fas fa-sync-alt me-2"></i> Los cambios se guardaron correctamente.';
                            break;
                        case 'eliminado':
                            $mensaje = '<i class="fas fa-trash-alt me-2"></i> El proyecto ha sido borrado.';
                            $clase = "alert-danger"; // Rojo para eliminar
                            break;
                        default:
                            $mensaje = "Operación realizada.";
                    }
                ?>
                <div class="alert <?= $clase ?> alert-dismissible fade show shadow-sm border-0" role="alert">
                    <?= $mensaje ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Tabla de proyectos -->
            <div class="table-container shadow-sm">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Imagen</th>
                            <th>Proyecto</th>
                            <th>Descripción</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($obras as $obra): ?>
                        <tr>
                            <!-- Imagen del proyecto -->
                            <td>
                                <?php $img = "data:image/jpeg;base64," . base64_encode($obra['imagen_url']); ?>
                                <img src="<?= $img ?>" class="img-preview-sm border">
                            </td>
                            <!-- Nombre del proyecto -->
                            <td class="fw-bold"><?= htmlspecialchars($obra['nombre']) ?></td>
                            <!-- Descripción recortada -->
                            <td class="text-muted small">
                                <?= substr(htmlspecialchars($obra['descripcion']), 0, 70) ?>...
                            </td>
                            <!-- Botones de acción -->
                            <td class="text-center">
                                <div class="btn-group">
                                    <!-- Editar -->
                                    <a href="editar_obra.php?id=<?= $obra['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary shadow-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <!-- Eliminar -->
                                    <a href="gestionar_obras.php?eliminar=<?= $obra['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger shadow-sm"
                                       onclick="return confirm('¿Seguro que quieres borrar este proyecto?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
