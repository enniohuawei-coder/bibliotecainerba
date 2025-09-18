<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "biblioteca_inerba");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$id = $_POST['id'] ?? '';
$tpdocumento = trim($_POST['tpdocumento'] ?? '');
$numdocumento = trim($_POST['numdocumento'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$contrasena = trim($_POST['contrasena'] ?? '');

if (!$id || !$tpdocumento || !$numdocumento || !$usuario) {
    $_SESSION['mensaje'] = "⚠️ Todos los campos son obligatorios.";
    $_SESSION['tipo'] = "error";
    header("Location: usregistrado.php");
    exit();
}

// Verificar si otro usuario tiene el mismo documento o nombre
$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE (numdocumento = ? OR usuario = ?) AND id != ?");
$stmt->bind_param("ssi", $numdocumento, $usuario, $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['mensaje'] = "❌ Otro usuario ya tiene ese número de documento o nombre.";
    $_SESSION['tipo'] = "error";
    $stmt->close();
    header("Location: usregistrado.php");
    exit();
}
$stmt->close();

// Actualizar usuario con o sin contraseña
if (!empty($contrasena)) {
    // Encriptar contraseña
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
    $actualizar = $conexion->prepare("UPDATE usuarios SET tpdocumento = ?, numdocumento = ?, usuario = ?, contrasena = ? WHERE id = ?");
    $actualizar->bind_param("ssssi", $tpdocumento, $numdocumento, $usuario, $hash, $id);
} else {
    $actualizar = $conexion->prepare("UPDATE usuarios SET tpdocumento = ?, numdocumento = ?, usuario = ? WHERE id = ?");
    $actualizar->bind_param("sssi", $tpdocumento, $numdocumento, $usuario, $id);
}

if ($actualizar->execute()) {
    $_SESSION['mensaje'] = "✅ Usuario modificado correctamente.";
    $_SESSION['tipo'] = "exito";
} else {
    $_SESSION['mensaje'] = "❌ Error al modificar: " . $conexion->error;
    $_SESSION['tipo'] = "error";
}

$actualizar->close();
$conexion->close();

header("Location: usregistrado.php");
exit();
