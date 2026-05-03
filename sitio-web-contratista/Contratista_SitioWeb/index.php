<?php 
// 1. REGLA DE ORO: session_start() SIEMPRE al puro inicio, antes de cualquier HTML.
session_start(); 
require_once('config/db.php');

try {
    $stmt = $pdo->query("SELECT * FROM proyectos ORDER BY id DESC");
    $proyectos = $stmt->fetchAll();
} catch (PDOException $e) {
    $proyectos = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/img/logofat.png">

    <title>Guillermo Ramírez | Contratista</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .card-img-container {
            overflow: hidden;
            position: relative;
        }
        .card-img-top {
            transition: transform 0.5s ease;
        }
        .card:hover .card-img-top {
            transform: scale(1.1);
        }
        .proyecto-link {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#inicio">
                <img src="assets/img/logo.png" alt="Guillermo Ramírez">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#proyectos">Proyectos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                    
                    <!-- BLOQUE DE SEGURIDAD: Solo visible si hay sesión activa -->
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-warning text-dark btn-admin px-4" href="admin/login.php">ADMIN</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <header id="inicio" class="hero-section text-center">
        <div class="container">
            <h1 class="display-2 fw-bold text-uppercase">Construimos tus sueños</h1>
            <p class="lead mb-4 fs-3">Excelencia y compromiso en cada detalle de su obra.</p>
            <a href="#proyectos" class="btn btn-warning btn-lg px-5 fw-bold shadow">EXPLORAR PROYECTOS</a>
        </div>
    </header>

    <section id="proyectos" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Nuestras Obras Recientes</h2>
            <div class="row g-4">
                <?php if ($proyectos): ?>
                    <?php foreach ($proyectos as $proyecto): ?>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <?php 
                                    $base64 = base64_encode($proyecto['imagen_url']);
                                    $imgSrc = "data:image/jpeg;base64," . $base64;
                                ?>
                                <a href="proyecto.php?id=<?= $proyecto['id'] ?>" class="card-img-container">
                                    <img src="<?= $imgSrc ?>" class="card-img-top" alt="<?= htmlspecialchars($proyecto['nombre']) ?>">
                                </a>
                                
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">
                                        <a href="proyecto.php?id=<?= $proyecto['id'] ?>" class="proyecto-link">
                                            <?= htmlspecialchars($proyecto['nombre']) ?>
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted small flex-grow-1">
                                        <?= substr(htmlspecialchars($proyecto['descripcion']), 0, 120) ?>...
                                    </p>
                                    <div class="mt-3">
                                        <a href="proyecto.php?id=<?= $proyecto['id'] ?>" class="btn btn-outline-warning btn-sm fw-bold">
                                            VER DETALLES <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">Aún no hay proyectos.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="servicios" class="py-5">
        <div class="container text-center">
            <h2 class="mb-5 fw-bold">Servicios Profesionales</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <i class="fas fa-hammer fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Remodelaciones</h4>
                    <p class="text-muted">Transformamos sus espacios existentes.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-hard-hat fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Obra Gris</h4>
                    <p class="text-muted">Estructuras sólidas y seguras.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-paint-roller fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Acabados de Lujo</h4>
                    <p class="text-muted">Detalles que definen su hogar.</p>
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

    <!-- Botones flotantes -->
    <a href="assets/docs/portafolio.pdf" class="pdf-float" target="_blank" download>
        <i class="fas fa-file-pdf me-2"></i> Ver Portafolio
    </a>

    <a href="https://wa.me/50670900381" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp me-2"></i> Cotizar por Whatsapp
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>