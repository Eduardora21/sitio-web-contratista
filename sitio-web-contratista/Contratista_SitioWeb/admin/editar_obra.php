<?php
// ==========================
// editar_obra.php
// Página para editar información de un proyecto/obra
// ==========================

// 1. Configuración de límites (importante para manejo de imágenes BLOB)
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

// Obtiene el ID del proyecto desde la URL (GET)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Cargar datos actuales del proyecto
$stmt = $pdo->prepare("SELECT * FROM proyectos WHERE id = ?");
$stmt->execute([$id]);
$proyecto = $stmt->fetch();

// Si no existe el proyecto, regresamos a la lista
if (!$proyecto) {
    header("Location: gestionar_obras.php");
    exit();
}

// 2. Procesar la actualización al enviar el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre      = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    try {
        // Inicia transacción para asegurar consistencia
        $pdo->beginTransaction();

        // Actualizar datos básicos (Nombre y Descripción)
        $stmt_upd = $pdo->prepare("UPDATE proyectos SET nombre = ?, descripcion = ? WHERE id = ?");
        $stmt_upd->execute([$nombre, $descripcion, $id]);

        // Si se subió una NUEVA imagen de portada, la reemplazamos
        if (!empty($_FILES['imagen']['tmp_name'])) {
            $portada = file_get_contents($_FILES['imagen']['tmp_name']);
            $stmt_portada = $pdo->prepare("UPDATE proyectos SET imagen_url = ? WHERE id = ?");
            $stmt_portada->execute([$portada, $id]);
        }

        // Agregar nuevas fotos a la galería (tabla proyecto_imagenes)
        if (!empty($_FILES['galeria']['name'][0])) {
            $stmt_galeria = $pdo->prepare("INSERT INTO proyecto_imagenes (proyecto_id, imagen_extra) VALUES (?, ?)");
            foreach ($_FILES['galeria']['tmp_name'] as $index => $tmp_name) {
                if ($_FILES['galeria']['error'][$index] == 0) {
                    $contenido_extra = file_get_contents($tmp_name);
                    $stmt_galeria->execute([$id, $contenido_extra]);
                }
            }
        }

        // Confirma cambios
        $pdo->commit();
        header("Location: gestionar_obras.php?msj=Obra actualizada correctamente");
        exit();
    } catch (Exception $e) {
        // Si ocurre error, revierte cambios
        $pdo->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}

// 3. Contar fotos actuales de la galería
$stmt_fotos = $pdo->prepare("SELECT count(*) FROM proyecto_imagenes WHERE proyecto_id = ?");
$stmt_fotos->execute([$id]);
$total_fotos_extra = $stmt_fotos->fetchColumn();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Obra | Panel Administrativo</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos internos -->
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
        .btn-warning { font-weight: bold; color: #212529; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <!-- Mensaje de error si ocurre -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <!-- Tarjeta principal -->
                <div class="card shadow-lg">
                    <div class="card-header bg-dark p-4">
                        <h3 class="mb-0 text-center text-warning text-uppercase">Editar Información de Obra</h3>
                    </div>
                    <div class="card-body p-5">
                        <!-- Formulario de edición -->
                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <!-- Nombre del proyecto -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre del Proyecto</label>
                                <input type="text" name="nombre" class="form-control" 
                                       value="<?= htmlspecialchars($proyecto['nombre']) ?>" required>
                            </div>
                            
                            <!-- Descripción -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="5" required>
                                    <?= htmlspecialchars($proyecto['descripcion']) ?>
                                </textarea>
                            </div>

                            <!-- Opciones de imágenes -->
                            <div class="row mt-4">
                                <!-- Portada -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Cambiar Portada (Opcional)</label>
                                    <input type="file" name="imagen" class="form-control" accept="image/*">
                                    <small class="text-muted">Dejar vacío para mantener la actual.</small>
                                </div>
                                
                                <!-- Galería -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-success">Añadir Fotos a Galería</label>
                                    <input type="file" name="galeria[]" class="form-control" accept="image/*" multiple>
                                    <small class="text-muted">Selecciona varias fotos nuevas.</small>
                                </div>
                            </div>

                            <!-- Información de fotos actuales -->
                            <div class="alert alert-warning d-flex align-items-center mt-3">
                                <i class="fas fa-images me-2"></i>
                                Actualmente tienes <strong><?= $total_fotos_extra ?></strong> fotos adicionales en este proyecto.
                            </div>

                            <!-- Botones de acción -->
                            <div class="d-flex justify-content-between align-items-center mt-5">
                                <a href="gestionar_obras.php" class="text-secondary text-decoration-none">← Cancelar y volver</a>
                                <button type="submit" class="btn btn-warning btn-lg px-5 shadow">ACTUALIZAR OBRA</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
