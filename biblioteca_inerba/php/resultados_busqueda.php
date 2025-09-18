<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$libros = [];
$busqueda_query = '';
$error_message = '';

if (isset($_GET['query']) && !empty($_GET['query'])) {
    $busqueda_query = trim($_GET['query']);

    try {
        // La consulta busca el término en el título, autor y descripción
        $stmt = $conn->prepare("SELECT titulo, autor, estado, disponible, portada_url, descripcion, archivo_pdf FROM libros WHERE titulo LIKE ? OR autor LIKE ? OR descripcion LIKE ? ORDER BY titulo ASC");
        $param = "%" . $busqueda_query . "%";
        $stmt->execute([$param, $param, $param]);
        $libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error_message = "Error al buscar libros: " . $e->getMessage();
    }
} else {
    // Si no se introduce ningún término de búsqueda, se redirige a la página de inicio
    header("Location: inicio.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de búsqueda: <?php echo htmlspecialchars($busqueda_query); ?> | Biblioteca</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="page-libros">

    <?php include 'menu.php'; ?>

    <a href="inicio.php" class="enlace-volver-inicio-historial">
        <i class="fas fa-home"></i> 
    </a>

    <main class="container">
        <h2 class="section-title">Resultados para: "<?php echo htmlspecialchars($busqueda_query); ?>"</h2>

        <?php if ($error_message): ?>
            <p class="mensaje-alerta error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php elseif (empty($libros)): ?>
            <p class="mensaje-alerta">No se encontraron resultados para su búsqueda.</p>
        <?php else: ?>
            <ul class="libros-list">
                <?php foreach ($libros as $libro): ?>
                    <li class="libro-item">
                        <div class="libro-content">
                            <div class="libro-portada-container">
                                <?php if ($libro['portada_url']): ?>
                                    <img src="<?php echo htmlspecialchars($libro['portada_url']); ?>" alt="Portada de <?php echo htmlspecialchars($libro['titulo']); ?>" class="libro-portada">
                                <?php else: ?>
                                    <div class="libro-sin-portada">No hay portada</div>
                                <?php endif; ?>
                            </div>
                            <div class="libro-detalles">
                                <h3><?php echo htmlspecialchars($libro['titulo']); ?></h3>
                                <p><strong>Autor:</strong> <?php echo htmlspecialchars($libro['autor']); ?></p>
                                <p><strong>Estado:</strong> <?php echo htmlspecialchars($libro['estado']); ?></p>
                                <p><strong>Disponibilidad:</strong>
                                    <?php if ($libro['disponible'] == 1): ?>
                                        <span style="color: green; font-weight: bold;">Disponible</span>
                                    <?php else: ?>
                                        <span style="color: red; font-weight: bold;">Prestado</span>
                                    <?php endif; ?>
                                </p>
                                <div class="libro-descripcion-container">
                                    <p>
                                        <strong>Descripción:</strong>
                                        <span class="descripcion-corta">
                                            <?php echo htmlspecialchars(substr($libro['descripcion'], 0, 150)); ?><?php echo (strlen($libro['descripcion']) > 150) ? '...' : ''; ?>
                                        </span>
                                        <span class="descripcion-completa" style="display: none;">
                                            <?php echo htmlspecialchars($libro['descripcion']); ?>
                                        </span>
                                    </p>
                                    <?php if (strlen($libro['descripcion']) > 150): ?>
                                        <a href="#" class="ver-mas-btn">Ver más...</a>
                                    <?php endif; ?>
                                </div>
                                <?php if ($libro['archivo_pdf']): ?>
                                    <a href="<?php echo htmlspecialchars($libro['archivo_pdf']); ?>" target="_blank" class="enlace-pdf"><i class="fas fa-file-pdf"></i> Leer libro</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>