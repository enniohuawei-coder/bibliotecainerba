<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $autor = $_POST['autor'] ?? '';
    $conn->prepare("INSERT INTO libros (titulo, autor, disponible) VALUES (?, ?, 1)")
         ->execute([$titulo, $autor]);
    header("Location: libros.php");
    exit();
}
?>
<h2>Agregar Libro</h2>
<form method="POST">
    <label>Título:</label><br>
    <input type="text" name="titulo" required><br><br>
    <label>Autor:</label><br>
    <input type="text" name="autor" required><br><br>
    <button type="submit">Guardar</button>
</form>