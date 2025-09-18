<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$generos = [];
$error_message = '';

try {
    $stmt = $conn->prepare("SELECT nombre FROM generos ORDER BY nombre ASC");
    $stmt->execute();
    $generos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_message = "Error al cargar los géneros: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Géneros | Biblioteca</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="page-generos page-inicio-background">

    <?php include 'menu.php'; ?>
    
    <main class="container">
        <h2 class="section-title">Géneros de Libros</h2>
        
        <?php if (isset($error_message)): ?>
            <p class="mensaje-alerta error"><?= htmlspecialchars($error_message) ?></p>
        <?php else: ?>
            <ul class="generos-list">
                <?php foreach ($generos as $genero): ?>
                    <li>
                        <a href="generos_libros.php?genero=<?= urlencode($genero['nombre']) ?>">
                            <i class="fas fa-bookmark genero-icon"></i><?= htmlspecialchars($genero['nombre']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>