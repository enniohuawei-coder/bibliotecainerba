<?php
session_start();
require_once 'conexion.php';

$id = $_GET['id'] ?? '';
$stmt = $conn->prepare("SELECT * FROM libros WHERE id = ?");
$stmt->execute([$id]);
$libro = $stmt->fetch();

if (!$libro) {
    echo "Libro no encontrado.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    $conn->prepare("UPDATE libros SET titulo = ?, autor = ?, disponible = ? WHERE id = ?")
         ->execute([$titulo, $autor, $disponible, $id]);
    header("Location: libros.php");
    exit();
}
?>
<h2>Editar Libro</h2>
<form method="POST">
    <label>Título:</label><br>
    <input type="text" name="titulo" value="<?= htmlspecialchars($libro['titulo']) ?>" required><br><br>
    <label>Autor:</label><br>
    <input type="text" name="autor" value="<?= htmlspecialchars($libro['autor']) ?>" required><br><br>
    <label>
        <input type="checkbox" name="disponible" <?= $libro['disponible'] ? 'checked' : '' ?>>
        Disponible
    </label><br><br>
    <button type="submit">Actualizar</button>
</form>