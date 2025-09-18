<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

$nombre = $_SESSION['usuario'];

// --- Datos de noticias de ejemplo (Puedes reemplazarlos con una base de datos más adelante) ---
$noticias = [
    [
        'id' => 1,
        'titulo' => 'Nuevas adquisiciones en la biblioteca digital',
        'fecha' => '10 de septiembre de 2025',
        'imagen' => '../img/noticias/libros-nuevo.jpg',
        'resumen' => 'Descubre las últimas 15 novelas y libros de investigación que se han añadido a nuestra colección digital. ¡No te los pierdas!',
        'contenido' => 'El día de hoy, la biblioteca ha incorporado una serie de nuevos títulos que enriquecen nuestra colección en diversas áreas como la ciencia, la ficción y la tecnología. Entre los más destacados se encuentran "El universo en una cáscara de nuez" de Stephen Hawking y "La carretera" de Cormac McCarthy. Estos libros ya están disponibles para su préstamo y descarga.'
    ],
    [
        'id' => 2,
        'titulo' => 'Taller de escritura creativa para estudiantes',
        'fecha' => '05 de septiembre de 2025',
        'imagen' => '../img/noticias/escrutura-creativa.jpg',
        'resumen' => 'Inscríbete en nuestro próximo taller de escritura, donde aprenderás técnicas de narrativa y creación de personajes. ¡Cupos limitados!',
        'contenido' => 'El taller de escritura creativa se llevará a cabo el próximo mes en el salón de usos múltiples. Este espacio está diseñado para que los estudiantes desarrollen sus habilidades literarias, exploren su voz como autores y compartan sus creaciones en un ambiente de apoyo. Se abordarán temas como la estructura de un relato, la construcción de diálogos y la edición de textos.'
    ],
    [
        'id' => 3,
        'titulo' => 'Conoce a la autora local Marían Rojas',
        'fecha' => '28 de agosto de 2025',
        'imagen' => '../img/noticias/autora.webp',
        'resumen' => 'Entrevista exclusiva con Marían Rojas, exalumna de nuestra institución y autora del aclamado libro "Como hacer que te pasen cosas buenas".',
        'contenido' => 'En una amena conversación, María Rojas compartió detalles sobre su proceso creativo, sus inspiraciones y cómo la biblioteca de nuestra institución fue un pilar fundamental en su formación. Su obra, que aborda temas de identidad y memoria, ha sido reconocida a nivel nacional. La autora nos anima a todos a seguir explorando el mundo de la literatura y a no dejar de escribir.'
    ],
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticias | Biblioteca Digital</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="page-noticias">

    <?php include 'menu.php'; ?>

    <a href="inicio.php" class="enlace-volver-inicio-historial">
        <i class="fas fa-home"></i>
    </a>

    <div class="noticias-container">
        <h1>Últimas Noticias Literarias y Académicas</h1>
        <div class="grid-noticias">
            <?php foreach ($noticias as $noticia): ?>
                <div class="card-noticia">
                    <img src="<?= htmlspecialchars($noticia['imagen']) ?>" alt="Imagen de noticia">
                    <div class="card-content">
                        <h2><?= htmlspecialchars($noticia['titulo']) ?></h2>
                        <p class="fecha"><?= htmlspecialchars($noticia['fecha']) ?></p>
                        <p class="resumen"><?= htmlspecialchars($noticia['resumen']) ?></p>
                        <a href="ver_noticia.php?id=<?= htmlspecialchars($noticia['id']) ?>" class="btn-leer-mas">Leer más</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>