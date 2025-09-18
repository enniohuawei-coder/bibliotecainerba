<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}
require_once 'conexion.php';

// Lógica para la barra de búsqueda
$busqueda = isset($_GET['query']) ? trim($_GET['query']) : '';
$sql = "SELECT titulo, autor, categoria, estado, portada_url, descripcion, archivo_pdf, disponible 
        FROM libros";

if (!empty($busqueda)) {
    $sql .= " WHERE titulo LIKE ? OR autor LIKE ?";
    $stmt = $conn->prepare($sql);
    $busqueda_con_comodines = '%' . $busqueda . '%';
    $stmt->execute([$busqueda_con_comodines, $busqueda_con_comodines]);
} else {
    $stmt = $conn->query($sql);
}

$libros = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros Disponibles</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="page-libros-disponibles">
    <?php include 'menu.php'; ?>

    <a href="inicio.php" class="enlace-volver-inicio-historial">
        <i class="fas fa-home"></i> 
    </a>

    <main class="container">
        <h2>Libros Disponibles</h2>
        
        <?php if (empty($libros) && !empty($busqueda)): ?>
            <p>No se encontraron libros que coincidan con la búsqueda.</p>
        <?php elseif (empty($libros)): ?>
            <p>No hay libros disponibles en la biblioteca.</p>
        <?php else: ?>
            <ul class="libros-list">
                <?php foreach ($libros as $libro): ?>
                    <li class="libro-item">
                        <div class="libro-content">
                            <?php if ($libro['portada_url']): ?>
                                <img src="<?php echo htmlspecialchars($libro['portada_url']); ?>" alt="Portada de <?php echo htmlspecialchars($libro['titulo']); ?>" class="libro-portada">
                            <?php else: ?>
                                <div class="libro-sin-portada">No hay portada</div>
                            <?php endif; ?>
                            
                            <div class="libro-detalles">
                                <p><strong>Título:</strong> <?php echo htmlspecialchars($libro['titulo']); ?></p>
                                <p><strong>Autor:</strong> <?php echo htmlspecialchars($libro['autor']); ?></p>
                                <p><strong>Categoría:</strong> <?php echo htmlspecialchars($libro['categoria']); ?></p>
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
                                    <a href="<?php echo htmlspecialchars($libro['archivo_pdf']); ?>" target="_blank" class="enlace-pdf"><i class="fas fa-file-pdf"></i> leer libro</a>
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