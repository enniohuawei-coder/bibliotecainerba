<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "biblioteca_inerba");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$id = $_POST['id'] ?? null;

if (!$id) {
    $_SESSION['mensaje'] = "❌ ID inválido.";
    $_SESSION['tipo'] = "error";
    header("Location: usregistrado.php");
    exit();
}

$stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $_SESSION['mensaje'] = "🗑️ Usuario eliminado correctamente.";
    $_SESSION['tipo'] = "exito";
} else {
    $_SESSION['mensaje'] = "❌ Error al eliminar: " . $stmt->error;
    $_SESSION['tipo'] = "error";
}

$stmt->close();
$conexion->close();

header("Location: usregistrado.php");
exit();
