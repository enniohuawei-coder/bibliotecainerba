<?php
session_start();

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "biblioteca_inerba");

if ($conexion->connect_error) {
    $_SESSION['mensaje'] = "❌ Conexión fallida: " . $conexion->connect_error;
    $_SESSION['tipo'] = "error";
    header("Location: ../index.php");
    exit();
}

// Obtener y sanitizar datos del formulario
$tpdocumento   = trim($_POST['tpdocumento']   ?? '');
$numdocumento  = trim($_POST['numdocumento']  ?? '');
$usuario       = trim($_POST['usuario']       ?? '');
$password    = $_POST['password']           ?? '';



// Verificar si numdocumento o usuario ya existen
$verificar = $conexion->prepare("SELECT id FROM usuarios WHERE numdocumento = ? OR usuario = ?");
$verificar->bind_param("ss", $numdocumento, $usuario);
$verificar->execute();
$verificar->store_result();

if ($verificar->num_rows > 0) {
    $_SESSION['mensaje'] = "❌ El número de documento o el usuario ya está registrado.";
    $_SESSION['tipo'] = "error";
    $verificar->close();
    $conexion->close();
    header("Location: ../index.php");
    exit();
}
$verificar->close();

// Encriptar contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insertar usuario
$stmt = $conexion->prepare("INSERT INTO usuarios (tpdocumento, numdocumento, usuario, password) VALUES (?, ?, ?, ?)");

if (!$stmt) {
    $_SESSION['mensaje'] = "❌ Error preparando la consulta.";
    $_SESSION['tipo'] = "error";
    header("Location: ../index.php");
    exit();
}

$stmt->bind_param("ssss", $tpdocumento, $numdocumento, $usuario, $password_hash);

if ($stmt->execute()) {
    $_SESSION['mensaje'] = "✅ Usuario registrado exitosamente.";
    $_SESSION['tipo'] = "exito";
} else {
    $_SESSION['mensaje'] = "❌ Error al registrar: " . $conexion->error; 
    $_SESSION['tipo'] = "error";
}

$stmt->close();
$conexion->close();

header("Location: ../index.php");
exit();