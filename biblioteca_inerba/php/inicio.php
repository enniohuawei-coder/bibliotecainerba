<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

$nombre = $_SESSION['usuario'];
$mostrar_animacion = !isset($_SESSION['animacion_vista']);

if ($mostrar_animacion) {
    $_SESSION['animacion_vista'] = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio | Biblioteca Digital</title>
    
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="page-inicio">

    <?php if ($mostrar_animacion): ?>
    <div id="welcome-animation" class="show">
        <div class="welcome-message">
            <h2>Bienvenido a nuestra Biblioteca</h2>
            <p><?= htmlspecialchars($nombre) ?></p>
        </div>
        <img src="../img/image_animacion.avif" alt="Libro animado" class="animated-image">
    </div>
    <script>
        // Oculta la animación tan pronto como se carga
        const welcomeAnimation = document.getElementById('welcome-animation');
        if (welcomeAnimation) {
            setTimeout(() => {
                welcomeAnimation.classList.add('hidden');
            }, 1500); // 1.5 segundos para ver la animación
        }
    </script>
    <?php endif; ?>

    <?php
     // Bloque de código para mostrar mensajes de alerta
     if (isset($_SESSION['mensaje'])): ?>
     <div class="mensaje-alerta barra <?php echo $_SESSION['tipo']; ?>">
     <p><?php echo $_SESSION['mensaje']; ?></p>
     </div>
     <?php
     // Borra las variables de sesión después de mostrarlas
     unset($_SESSION['mensaje']);
     unset($_SESSION['tipo']);
     ?>
     <?php endif; ?>

    <?php include 'menu.php'; ?>

    <header class="top-header">
        <div class="header-inner">
            <div class="logo-area">
                <img src="../img/LOGO.png" alt="Logo Biblioteca" class="logo-img">
                <div class="title-group">
                    <h1><i class="fas fa-university"></i> BIBLIOTEC <span></span></h1>
                    <p class="bienvenida">Bienvenido, <strong><?= htmlspecialchars($nombre) ?></strong></p>
                </div>
            </div>

            <nav class="main-nav">
                <a href="#" class="active">Inicio</a>
                <a href="interactivos.php">Interactivos</a>
                <a href="noticias.php">noticias</a>
                <a href="#">Acerca de nosotros</a>
            </nav>

            <div class="user-info">
                <div class="top-right-section">
                    <div class="institution-logos">
                        <img src="../img/logo_colegio.jpg" class="institution-logo" alt="Logo Colegio">
                        <span class="divider">|</span>
                        <img src="../img/logo_sena.png" class="institution-logo" alt="Logo SENA">
                    </div>
                    <div class="logout-button-wrapper">
                        <a href="cerrar_sesion.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <div class="search-section">
        <div class="search-content">
            <div class="search-message">
                <?php
                echo "<h2>Explora nuestra colección digital</h2>";
                echo "<p>Utiliza la navegación superior o la búsqueda para comenzar.</p>";
                ?>
            </div>
            
            <div class="search-bar-container">
                <form action="resultados_busqueda.php" method="GET" class="search-bar-form">
                    <div class="search-bar">
                        <input type="text" name="query" class="search-input" placeholder="Buscar libros, autores, o palabras clave..." required>
                        <button type="submit" class="search-button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            </div>
    </div>

    <hr style="border: none; border-top: 4px solid #fff; margin: 40px auto; width: 90%; opacity: 1;">

    <div class="carousel-container">
        <div class="carousel-slide">
            <img src="../img/carrusel_4.jpeg" alt="Imagen 4 (Copia)">
            <img src="../img/carrusel_1.webp" alt="Imagen 1">
            <img src="../img/carrusel_2.jpg" alt="Imagen 2">
            <img src="../img/carrusel_3.jpg" alt="Imagen 3">
            <img src="../img/carrusel_4.jpeg" alt="Imagen 4">
            <img src="../img/carrusel_1.webp" alt="Imagen 1 (Copia)">
        </div>
        <button class="carousel-btn prev">&#10094;</button>
        <button class="carousel-btn next">&#10095;</button>
    </div>
    
    <script>
        // Obtiene el contenedor del mensaje de alerta //
        const alertMessage = document.querySelector('.mensaje-alerta');
        
        if (alertMessage) {
            setTimeout(() => {
                alertMessage.style.display = 'none';
            }, 2000); 
        }
    </script>
    <script src="../js/script.js"></script>
</body>
</html>