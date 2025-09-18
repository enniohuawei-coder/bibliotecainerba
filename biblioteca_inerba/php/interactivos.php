<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactivos | Biblioteca Digital</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="page-libros page-inicio-background">

    <?php include 'menu.php'; ?>
    
    <a href="inicio.php" class="enlace-volver-inicio-historial">
        <i class="fas fa-home"></i>
    </a>

    <main class="container">
        <h2 class="section-title">Libros y Actividades Interactivas</h2>

        <div class="interactivo-seccion">
            <h3>Libros con elementos multimedia</h3>
            <div class="interactivos-container">
                <div class="interactivo-item">
                    <img src="../img/interactivos/revolucion_francesa.webp" alt="Libro de historia">
                    <h4>La historia a través de los videos</h4>
                    <p>Un libro de historia con videos incrustados que narran eventos clave.</p>
                    <a href="#" class="enlace-interactivo" id="video-libro-btn" data-video-url="https://www.youtube.com/embed/xMKv5-8MVpE">Ver video</a>
                </div>
                <div class="interactivo-item">
                    <img src="../img/interactivos/sistema_digestivo.webp" alt="Libro de biología">
                    <h4>El Viaje a través del Cuerpo Humano</h4>
                    <p>Explora el sistema digestivo con animaciones en 3D y videos de los órganos en acción.</p>
                    <a href="#" class="enlace-interactivo" id="video-libro-biologia-btn" data-video-url="https://www.youtube.com/embed/_T_vmcLyTzI">Ver animaciones</a>
                </div>
                <div class="interactivo-item">
                    <img src="../img/interactivos/impresionismo.jpg" alt="Libro de arte">
                    <h4>El Impresionismo en movimiento</h4>
                    <p>Sumérgete en el mundo del arte con galerías interactivas y audios que describen las técnicas de los pintores.</p>
                    <a href="#" class="enlace-interactivo" id="galeria-arte-btn" data-gallery-id="arte">Ver galería</a>
                    <a href="#" class="enlace-interactivo" id="audio-arte-btn" data-audio-url="../audios/impresionismo.mp3">
                        <i class="fas fa-volume-up"></i> Escuchar descripción
                    </a>
                </div>
            </div>
        </div>

        <div class="interactivo-seccion">
            <h3>Juegos de preguntas y respuestas</h3>
            <div class="interactivos-container">
                <div class="interactivo-item">
                    <img src="../img/interactivos/Quijote.jpg" alt="Juego de preguntas">
                    <h4>Pon a prueba tus conocimientos de Don Quijote</h4>
                    <p>Un divertido juego de preguntas y respuestas sobre "El Quijote de la Mancha".</p>
                    <a href="#" class="enlace-interactivo" id="quijote-btn">Jugar ahora</a>
                </div>
                <div class="interactivo-item">
                    <img src="../img/interactivos/principito.jpg" alt="El Principito">
                    <h4>Quiz de El Principito</h4>
                    <p>Demuestra cuánto sabes sobre las aventuras del Principito en su planeta y en la Tierra.</p>
                    <a href="#" class="enlace-interactivo" id="principito-btn">Jugar ahora</a>
                </div>
            </div>
        </div>

        <div class="interactivo-seccion">
            <h3>Historias interactivas: Elige tu propia aventura</h3>
            <div class="interactivos-container">
                <div class="interactivo-item">
                    <img src="../img/interactivos/misterio_faro/faro_abandonado.jpg" alt="Aventura interactiva">
                    <h4>El misterio del faro abandonado</h4>
                    <p>Tus decisiones guiarán la historia. ¿Serás capaz de resolver el misterio?</p>
                    <a href="#" class="enlace-interactivo" id="historia-interactiva">Empezar aventura</a>
                </div>
            </div>
        </div>
        
        <div class="interactivo-seccion">
            <h3>Ejercicios y simulaciones</h3>
            <div class="interactivos-container">
                <div class="interactivo-item">
                    <img src="../img/interactivos/organos/sistema-organos.jpg" alt="Simulador de órganos">
                    <h4>Constructor de Órganos del Cuerpo Humano</h4>
                    <p>Arrastra y suelta los órganos en el lugar correcto para construir el cuerpo humano.</p>
                    <a href="#" class="enlace-interactivo" id="organos-btn">Empezar simulación</a>
                </div>
                <div class="interactivo-item">
                    <img src="../img/interactivos/poemas.jpg" alt="Simulador de poemas">
                    <h4>Creación de Poemas con "Palabras Mágicas"</h4>
                    <p>Usa palabras clave para generar un poema único y personal.</p>
                    <a href="#" class="enlace-interactivo" id="poemas-btn">Empezar a crear</a>
                </div>
            </div>
        </div>
    </main>

    <div id="videoModal" class="modal-container">
        <div class="modal-content" id="gallery-modal-content">
            <span class="close-modal-btn">&times;</span>
            <div id="video-embed"></div>
            <div id="carousel-container" class="carousel-container" style="display:none;">
                <div class="carousel-track"></div>
                <button class="carousel-btn prev-btn">&lt;</button>
                <button class="carousel-btn next-btn">&gt;</button>
                <div class="carousel-dots"></div>
            </div>
        </div>
    </div>

    <div id="quijoteModal" class="modal-container">
        <div class="modal-content game-content">
            <span class="close-modal-btn">&times;</span>
            <div id="quijote-container">
                </div>
        </div>
    </div>

    <div id="principitoModal" class="modal-container">
        <div class="modal-content game-content">
            <span class="close-modal-btn">&times;</span>
            <div id="principito-container">
                </div>
        </div>
    </div>

    <div id="historiaModal" class="modal-container">
        <div class="modal-content historia-content">
            <span class="close-modal-btn">&times;</span>
            <div id="historia-container">
                </div>
        </div>
    </div>

    <div id="organosModal" class="modal-container">
        <div class="modal-content simulacion-content">
            <span class="close-modal-btn">&times;</span>
            <div id="organos-container">
            </div>
        </div>
    </div>

    <div id="poemasModal" class="modal-container">
        <div class="modal-content simulacion-content">
            <span class="close-modal-btn">&times;</span>
            <div id="poemas-container">
            </div>
        </div>
    </div>

    <div id="audio-player-container">
        <span class="close-audio-player"><i class="fas fa-times"></i></span>
        <div id="audio-embed"></div>
    </div>

    <script src="../js/interactivos.js"></script>
</body>
</html>