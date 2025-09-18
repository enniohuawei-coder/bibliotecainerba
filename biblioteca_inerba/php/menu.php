<?php
// Este archivo contiene la lógica para generar dinámicamente el menú de navegación.
// Se debe incluir en las páginas donde se necesite mostrar el menú.

// Incluye la conexión a la base de datos
require_once 'conexion.php';

try {
    // Consulta para obtener los nombres de los géneros
    $stmt = $conn->prepare("SELECT nombre FROM generos ORDER BY nombre ASC");
    $stmt->execute();
    $generos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // En caso de error, asegura que $generos sea un array vacío para evitar errores
    $generos = [];
}

// Mapea cada nombre de género con el ícono de Font Awesome correspondiente
$genero_iconos = [
    'Romance' => 'fas fa-heart',
    'Ciencia Ficción' => 'fas fa-robot',
    'Fantasía' => 'fas fa-dragon',
    'Historia' => 'fas fa-landmark',
    'Ciencia' => 'fas fa-atom',
    'Educación' => 'fas fa-graduation-cap',
    'salud' => 'fas fa-notes-medical',
];
?>

<div class="top-nav-bar">
    <div class="nav-links">
        <i class="fas fa-bars menu-icon"></i>

        <div class="dropdown">
            <button class="dropdown-btn"><i class="fas fa-layer-group"></i> Préstamos y Devoluciones</button>
            <div class="dropdown-content">
                <a href="prestamo.php"><i class="fas fa-book-reader"></i> Registrar Préstamo</a>
                <a href="devolver.php"><i class="fas fa-undo"></i> Devolver Libro</a>
                <a href="libros_disponibles.php"><i class="fas fa-book-open"></i> Libros Disponibles</a>
                <a href="historial.php"><i class="fas fa-history"></i> Historial</a>
            </div>
        </div>

        <a href="registrar_libro.php" class="nav-link-btn"><i class="fas fa-plus-circle"></i> Registrar Libros</a>
        <a href="administrar_libros.php" class="nav-link-btn"><i class="fas fa-edit"></i> Editar Libros</a>
        <a href="usuarios.php" class="nav-link-btn"><i class="fas fa-users"></i> Usuarios</a>

        <div class="dropdown">
            <button class="dropdown-btn"><i class="fas fa-tags"></i> Géneros</button>
            <div class="dropdown-content">
                <?php foreach ($generos as $genero): ?>
                    <?php
                    $icono_clase = isset($genero_iconos[$genero['nombre']]) ? $genero_iconos[$genero['nombre']] : 'fas fa-book';
                    ?>
                    <a href="generos_libros.php?genero=<?php echo urlencode($genero['nombre']); ?>">
                        <i class="<?php echo htmlspecialchars($icono_clase); ?>"></i> <?php echo htmlspecialchars($genero['nombre']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="right-icons">
        <div class="search-container">
            <form action="libros_disponibles.php" method="get" class="search-form" id="search-form">
                <input type="text" name="query" placeholder="Buscar libros..." class="search-input">
                <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
            </form>
        </div>
        <i class="fas fa-search search-icon-btn" id="search-toggle"></i>
    </div>
</div>