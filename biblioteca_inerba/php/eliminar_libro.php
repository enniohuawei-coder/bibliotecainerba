<?php
session_start();

if (!isset($_SESSION['usuario']) || !isset($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$id = $_GET['id'];

try {
    // Eliminar el libro de la base de datos
    $stmt = $conn->prepare("DELETE FROM libros WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['mensaje_edicion'] = "El libro se ha eliminado correctamente.";
        $_SESSION['tipo_mensaje'] = 'success';
    } else {
        $_SESSION['mensaje_edicion'] = "Error al eliminar el libro.";
        $_SESSION['tipo_mensaje'] = 'error';
    }
} catch (PDOException $e) {
    $_SESSION['mensaje_edicion'] = "Error de base de datos: " . $e->getMessage();
    $_SESSION['tipo_mensaje'] = 'error';
}

header("Location: administrar_libros.php");
exit();
?>