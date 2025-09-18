<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}
require_once 'conexion.php';

$libros = $conn->query("SELECT * FROM libros ORDER BY titulo ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Libros</title>
</head>

<body>
    <h2>Libros Registrados</h2>
    <a href="agregar.php">➕ Agregar Libro</a>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Disponible</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($libros as $libro): ?>
        <tr>
            <td><?= $libro['id'] ?></td>
            <td><?= htmlspecialchars($libro['titulo']) ?></td>
            <td><?= htmlspecialchars($libro['autor']) ?></td>
            <td><?= $libro['disponible'] ? 'Sí' : 'No' ?></td>
            <td>
                <a href="editar.php?id=<?= $libro['id'] ?>">✏️ Editar</a> |
                <a href="eliminar.php?id=<?= $libro['id'] ?>" onclick="return confirm('¿Eliminar este libro?')">🗑️
                    Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>