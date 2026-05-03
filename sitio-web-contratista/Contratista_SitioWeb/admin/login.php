<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Estilos internos -->
    <style>
        body { background-color: #212529; } 
        .card { border: none; border-radius: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row min-vh-100 align-items-center justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">
                
                <!-- Tarjeta de acceso -->
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <!-- Título del panel -->
                        <h3 class="text-center mb-4">Panel Contratista</h3>
                        
                        <!-- Formulario de login -->
                        <form action="auth.php" method="POST">
                            <!-- Campo usuario -->
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" name="usuario" class="form-control" placeholder="Ej: admin" required>
                            </div>
                            <!-- Campo contraseña -->
                            <div class="mb-4">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <!-- Botón de acceso -->
                            <button type="submit" class="btn btn-warning w-100 fw-bold">INGRESAR</button>
                        </form>
                    </div>
                </div>

                <!-- Enlace de regreso al sitio público -->
                <div class="text-center mt-3">
                    <a href="../index.php" class="text-secondary text-decoration-none">← Volver al sitio público</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
