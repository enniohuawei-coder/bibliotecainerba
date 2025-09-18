<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

// Variable para el término de búsqueda
$busqueda = '';
if (isset($_GET['busqueda'])) {
    $busqueda = trim($_GET['busqueda']);
}

// Obtener libros de la base de datos, con la opción de búsqueda
try {
    if (!empty($busqueda)) {
        // Si hay un término de búsqueda, usamos una consulta con WHERE
        $stmt = $conn->prepare("SELECT id, titulo, autor, categoria, estado FROM libros WHERE titulo LIKE ? OR autor LIKE ? ORDER BY titulo ASC");
        $parametro_busqueda = '%' . $busqueda . '%';
        $stmt->execute([$parametro_busqueda, $parametro_busqueda]);
    } else {
        // Si no hay búsqueda, obtenemos todos los libros
        $stmt = $conn->prepare("SELECT id, titulo, autor, categoria, estado FROM libros ORDER BY titulo ASC");
        $stmt->execute();
    }
    $libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al obtener libros: " . $e->getMessage();
    $libros = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Libros</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="page-administrar-libros">
    <?php include 'menu.php'; ?>

    <main class="container">
        <h2>Administrar Libros</h2>
        
        <div id="search-container">
            <form action="administrar_libros.php" method="GET">
                <input type="text" name="busqueda" placeholder="Buscar por título o autor..." value="<?= htmlspecialchars($busqueda) ?>">
                <button type="submit" class="btn-search">Buscar</button>
            </form>
        </div>
        
        <?php if (isset($_SESSION['mensaje_edicion'])): ?>
            <div class="mensaje <?php echo $_SESSION['tipo_mensaje']; ?>">
                <?php echo $_SESSION['mensaje_edicion']; ?>
            </div>
            <?php
            unset($_SESSION['mensaje_edicion']);
            unset($_SESSION['tipo_mensaje']);
            ?>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th> <th>Título</th>
                        <th>Autor</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($libros) > 0): ?>
                        <?php foreach ($libros as $libro): ?>
                            <tr>
                                <td><?= htmlspecialchars($libro['id']) ?></td> <td><?= htmlspecialchars($libro['titulo']) ?></td>
                                <td><?= htmlspecialchars($libro['autor']) ?></td>
                                <td><?= htmlspecialchars($libro['categoria']) ?></td>
                                <td><?= htmlspecialchars($libro['estado']) ?></td>
                                <td class="acciones">
                                    <a href="editar_libro.php?id=<?= $libro['id'] ?>" class="btn-editar"><i class="fas fa-edit"></i> Editar</a>
                                    <a href="#" class="btn-eliminar" data-id="<?= $libro['id'] ?>"><i class="fas fa-trash-alt"></i> Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-results"> <?php if (!empty($busqueda)): ?>
                                    No se encontraron libros que coincidan con la búsqueda.
                                <?php else: ?>
                                    No hay libros registrados.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="back-link">
            <a href="inicio.php"><i class="fas fa-arrow-left"></i> Volver a inicio</a>
        </div>
    </main>
    <script src="../js/script.js"></script>
    <script>
        // Lógica para el botón de eliminar
        document.querySelectorAll('.btn-eliminar').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const libroId = this.getAttribute('data-id');
                if (confirm('¿Estás seguro de que deseas eliminar este libro? Esta acción no se puede deshacer.')) {
                    window.location.href = `eliminar_libro.php?id=${libroId}`;
                }
            });
        });
    </script>
</body>
</html>