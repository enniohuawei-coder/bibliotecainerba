<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

$nombre = $_SESSION['usuario'];
$id_noticia = $_GET['id'] ?? null;

// --- Datos de noticias de ejemplo (los mismos del archivo anterior) ---
$noticias = [
    [
        'id' => 1,
        'titulo' => 'Nuevas adquisiciones en la biblioteca digital',
        'fecha' => '10 de septiembre de 2025',
        'imagen' => '../img/noticia_libros.jpg',
        'resumen' => 'Descubre las últimas 15 novelas y libros de investigación que se han añadido a nuestra colección digital. ¡No te los pierdas!',
        'contenido' => 'El día de hoy, la biblioteca ha incorporado una serie de nuevos títulos que enriquecen nuestra colección en diversas áreas como la ciencia, la ficción y la tecnología. Entre los más destacados se encuentran "El universo en una cáscara de nuez" de Stephen Hawking y "La carretera" de Cormac McCarthy. Estos libros ya están disponibles para su préstamo y descarga.'
    ],
    [
        'id' => 2,
        'titulo' => 'Taller de escritura creativa para estudiantes',
        'fecha' => '05 de septiembre de 2025',
        'imagen' => '../img/noticia_taller.jpg',
        'resumen' => 'Inscríbete en nuestro próximo taller de escritura, donde aprenderás técnicas de narrativa y creación de personajes. ¡Cupos limitados!',
        'contenido' => 'El taller de escritura creativa se llevará a cabo el próximo mes en el salón de usos múltiples. Este espacio está diseñado para que los estudiantes desarrollen sus habilidades literarias, exploren su voz como autores y compartan sus creaciones en un ambiente de apoyo. Se abordarán temas como la estructura de un relato, la construcción de diálogos y la edición de textos.'
    ],
    [
        'id' => 3,
        'titulo' => 'Conoce a la autora local María Rojas',
        'fecha' => '28 de agosto de 2025',
        'imagen' => '../img/noticia_autora.jpg',
        'resumen' => 'Entrevista exclusiva con María Rojas, exalumna de nuestra institución y autora del aclamado libro "El eco de las palabras".',
        'contenido' => 'En una amena conversación, María Rojas compartió detalles sobre su proceso creativo, sus inspiraciones y cómo la biblioteca de nuestra institución fue un pilar fundamental en su formación. Su obra, que aborda temas de identidad y memoria, ha sido reconocida a nivel nacional. La autora nos anima a todos a seguir explorando el mundo de la literatura y a no dejar de escribir.'
    ],
];

// Buscar la noticia por ID
$noticia_encontrada = null;
foreach ($noticias as $item) {
    if ($item['id'] == $id_noticia) {
        $noticia_encontrada = $item;
        break;
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticia | Biblioteca Digital</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="page-noticias">

    <?php include 'menu.php'; ?>

    <div class="noticia-detalle-container">
        <?php if ($noticia_encontrada): ?>
            <div class="imagen-portada">
                <img src="<?= htmlspecialchars($noticia_encontrada['imagen']) ?>" alt="Imagen de la noticia">
            </div>
            <div class="contenido-noticia">
                <h1><?= htmlspecialchars($noticia_encontrada['titulo']) ?></h1>
                <p class="fecha"><?= htmlspecialchars($noticia_encontrada['fecha']) ?></p>
                <p><?= nl2br(htmlspecialchars($noticia_encontrada['contenido'])) ?></p>
                <a href="noticias.php" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver a Noticias</a>
            </div>
        <?php else: ?>
            <div class="noticia-error">
                <h2>Noticia no encontrada</h2>
                <p>Lo sentimos, la noticia que buscas no existe o ha sido eliminada.</p>
                <a href="noticias.php" class="btn-volver">Volver a Noticias</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>