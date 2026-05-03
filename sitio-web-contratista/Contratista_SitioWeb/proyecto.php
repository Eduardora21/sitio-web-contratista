<?php
// 1. Iniciar sesión para controlar la visibilidad del botón ADMIN
session_start();
require_once('config/db.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM proyectos WHERE id = ?");
$stmt->execute([$id]);
$proyecto = $stmt->fetch();

if (!$proyecto) {
    header("Location: index.php");
    exit();
}

$stmt_img = $pdo->prepare("SELECT imagen_extra FROM proyecto_imagenes WHERE proyecto_id = ?");
$stmt_img->execute([$id]);
$galeria = $stmt_img->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/img/logofat.png">

    <title><?= htmlspecialchars($proyecto['nombre']) ?> | Guillermo Ramírez</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css?v=1.3">
</head>
<body style="background-color: #f8f9fa;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top" style="background-color: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logo.png" alt="Logo" style="height: 120px; margin-top: -20px; margin-bottom: -20px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#proyectos">Proyectos</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#servicios">Servicios</a></li>
                    
                    <!-- Solo visible si el usuario está logueado -->
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-warning text-dark px-4 fw-bold" href="admin/login.php" style="font-size: 0.8rem;">ADMIN</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section style="padding: 60px 0;">
        <div class="container">
            <div class="row g-5">
                
                <!-- COLUMNA IZQUIERDA: Portada y Galería -->
                <div class="col-lg-7">
                    <img src="data:image/jpeg;base64,<?= base64_encode($proyecto['imagen_url']) ?>" 
                         style="width: 100%; height: auto; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 25px;">

                    <?php if (count($galeria) > 0): ?>
                    <div class="mt-4">
                        <h4 class="fw-bold mb-4 text-uppercase" style="font-size: 1.1rem; letter-spacing: 1px;">Más imágenes de la obra</h4>
                        <div class="row g-3">
                            <?php foreach ($galeria as $foto): ?>
                                <div class="col-6">
                                    <img src="data:image/jpeg;base64,<?= base64_encode($foto['imagen_extra']) ?>" 
                                         style="width: 100%; height: 220px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- COLUMNA DERECHA: Información -->
                <div class="col-lg-5">
                    <div style="background: #fff; padding: 35px; border-radius: 15px; border-left: 6px solid #ffc107; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                        <h1 class="fw-bold mb-3" style="font-size: 2.2rem;"><?= htmlspecialchars($proyecto['nombre']) ?></h1>
                        <p class="text-warning fw-bold text-uppercase small mb-4">Descripción del Proyecto</p>
                        
                        <div id="wrapper-texto" style="max-height: 160px; overflow: hidden; transition: max-height 0.6s ease; position: relative;">
                            <div class="text-muted" style="text-align: justify; line-height: 1.8;">
                                <?= nl2br(htmlspecialchars($proyecto['descripcion'])) ?>
                            </div>
                            <div id="fade-overlay" style="position: absolute; bottom: 0; left: 0; width: 100%; height: 50px; background: linear-gradient(transparent, white);"></div>
                        </div>

                        <button onclick="toggleDescripcion()" id="btn-expandir" class="btn btn-link text-warning fw-bold p-0 mt-2" style="text-decoration: none; font-size: 0.9rem;">
                            <i class="fas fa-plus-circle me-1"></i> LEER MÁS
                        </button>

                        <div class="mt-5">
                            <a href="https://wa.me/50670900381" class="btn btn-dark w-100 py-3 fw-bold shadow" style="border-radius: 8px;">
                                <i class="fab fa-whatsapp me-2 text-warning"></i> CONSULTAR OBRA
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="footer bg-dark text-white" style="padding: 60px 0 30px 0; margin-top: 50px; border-top: 2px solid #ffc107;">
    <div class="container">
        <div class="row g-4 text-md-start text-center">
            
            <div class="col-md-4">
                <h5 class="fw-bold text-warning mb-4">GUILLERMO RAMÍREZ</h5>
                <p class="text-white small" style="line-height: 1.8; opacity: 0.9;">
                    Especialistas en construcción y remodelación con altos estándares de calidad en Costa Rica. 
                    Damos vida a sus proyectos con solidez y diseño moderno.
                </p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold text-white mb-4">CONTACTO DIRECTO</h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <a href="tel:+50670900381" class="text-white text-decoration-none small">
                            <i class="fas fa-phone me-2 text-warning"></i> +506 7090 0381
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="mailto:gullermoramirez749@gmail.com" class="text-white text-decoration-none small">
                            <i class="fas fa-envelope me-2 text-warning"></i> gullermoramirez749@gmail.com
                        </a>
                    </li>
                    <li class="mb-3">
                        <span class="text-white small">
                            <i class="fas fa-map-marker-alt me-2 text-warning"></i> Heredia, Costa Rica
                        </span>
                    </li>
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold text-white mb-4">CONSULTAR POR UNA OBRA</h5>
                <p class="small text-white mb-3" style="opacity: 0.8;">Indique qué proyecto tiene en mente:</p>
                
                <form action="mailto:gullermoramirez749@gmail.com" method="GET" enctype="text/plain">
                    <div class="mb-2">
                        <input type="text" name="subject" class="form-control form-control-sm border-0 text-dark" 
                               placeholder="Ej: Presupuesto Casa Moderna" required 
                               style="background-color: #f8f9fa;">
                    </div>
                    <div class="mb-2">
                        <textarea name="body" class="form-control form-control-sm border-0 text-dark" 
                                  placeholder="Cuéntenos brevemente su idea..." rows="2" 
                                  style="background-color: #f8f9fa;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">
                        <i class="fas fa-paper-plane me-2"></i>INICIAR CONSULTA POR CORREO
                    </button>
                </form>
            </div>
        </div>

        <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.2);">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-md-start text-center">
                <p class="mb-0 small text-white" style="opacity: 0.7;">&copy; 2026 Guillermo Ramírez - Contratista. Profesionales en Construcción.</p>
            </div>
            <div class="col-md-6 text-md-end text-center mt-3 mt-md-0">
                <a href="#" class="text-white me-3 text-decoration-none"><i class="fab fa-facebook-f text-warning"></i></a>
                <a href="#" class="text-white me-3 text-decoration-none"><i class="fab fa-instagram text-warning"></i></a>
                <a href="https://wa.me/50670900381" class="text-white text-decoration-none"><i class="fab fa-whatsapp text-warning"></i></a>
            </div>
        </div>
    </div>
</footer>

    <a href="assets/docs/portafolio.pdf" class="pdf-float" target="_blank" download>
        <i class="fas fa-file-pdf me-2"></i> Ver Portafolio
    </a>

    <script src="assets/js/proyecto-detalle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>