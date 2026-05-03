<?php
// ==========================
// subir_obra.php
// Página para registrar un nuevo proyecto/obra
// ==========================

// Configuración de límites de carga y memoria (para imágenes BLOB)
ini_set('upload_max_filesize', '20M');
ini_set('post_max_size', '20M');
ini_set('memory_limit', '128M'); 
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inicia la sesión para validar acceso
session_start();

// Verificamos sesión con el nombre usado en auth.php
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Conexión a la base de datos
require_once('../config/db.php');

// Procesar formulario al enviar datos
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre      = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    
    try {
        // Inicia transacción para asegurar consistencia
        $pdo->beginTransaction();

        // 1. Procesar Imagen Principal (obligatoria)
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
            $imagen_principal = file_get_contents($_FILES['imagen']['tmp_name']);
        } else {
            throw new Exception("La imagen principal es obligatoria.");
        }

        // Insertar proyecto base en la tabla proyectos
        $stmt = $pdo->prepare("INSERT INTO proyectos (nombre, descripcion, imagen_url) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $descripcion, $imagen_principal]);
        
        // Obtener el ID del proyecto recién insertado
        $proyecto_id = $pdo->lastInsertId();

        // 2. Procesar Galería (Imágenes adicionales opcionales)
        if (!empty($_FILES['galeria']['name'][0])) {
            $stmt_galeria = $pdo->prepare("INSERT INTO proyecto_imagenes (proyecto_id, imagen_extra) VALUES (?, ?)");
            
            foreach ($_FILES['galeria']['tmp_name'] as $index => $tmp_name) {
                // Verificamos que no haya error en cada archivo individual
                if ($_FILES['galeria']['error'][$index] == 0) {
                    $contenido_extra = file_get_contents($tmp_name);
                    $stmt_galeria->execute([$proyecto_id, $contenido_extra]);
                }
            }
        }

        // Confirma cambios
        $pdo->commit();
        header("Location: gestionar_obras.php?msj=Proyecto creado con éxito");
        exit();

    } catch (Exception $e) {
        // Si ocurre error, revierte cambios
        $pdo->rollBack();
        $error_msj = "Error al subir: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Obra | Panel Administrativo</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos internos -->
    <style>
        body { background-color: #f4f7f6; }
        .card { border-radius: 15px; }
        .btn-warning { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <!-- Mensaje de error si ocurre -->
                <?php if (isset($error_msj)): ?>
                    <div class="alert alert-danger"><?= $error_msj ?></div>
                <?php endif; ?>

                <!-- Tarjeta principal -->
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-dark text-white p-4">
                        <h3 class="mb-0 text-center text-warning">REGISTRAR NUEVA OBRA</h3>
                    </div>
                    <div class="card-body p-5">
                        <!-- Formulario de registro -->
                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <!-- Nombre del proyecto -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre del Proyecto</label>
                                <input type="text" name="nombre" class="form-control form-control-lg" required>
                            </div>
                            
                            <!-- Descripción -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descripción Detallada</label>
                                <textarea name="descripcion" class="form-control" rows="5" required></textarea>
                            </div>

                            <!-- Opciones de imágenes -->
                            <div class="row mt-4">
                                <!-- Imagen principal -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-dark">Imagen de Portada</label>
                                    <input type="file" name="imagen" class="form-control" accept="image/*" required>
                                </div>
                                
                                <!-- Galería opcional -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-dark">Fotos de Galería (Opcional)</label>
                                    <input type="file" name="galeria[]" class="form-control" accept="image/*" multiple>
                                    <small class="text-muted">Puedes seleccionar varias fotos a la vez.</small>
                                </div>
                            </div>

                            <!-- Botones de acción -->
                            <div class="d-flex justify-content-between align-items-center mt-5">
                                <a href="dashboard.php" class="text-secondary text-decoration-none">← Volver al panel</a>
                                <button type="submit" class="btn btn-warning btn-lg px-5 shadow">GUARDAR PROYECTO</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
