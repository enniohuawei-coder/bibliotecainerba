<?php
session_start();

// Sanitización de entradas
$tipo      = $_POST['tipo']      ?? '';
$documento = $_POST['documento'] ?? '';
$usuario   = strtolower(trim($_POST['usuario'] ?? ''));
$password  = $_POST['password']  ?? '';

// Validación básica
if (empty($tipo) || empty($documento) || empty($usuario) || empty($password)) {
    $_SESSION['mensaje'] = '⚠️ Todos los campos son obligatorios.';
    $_SESSION['tipo'] = 'error';
    header('Location: ../index.php');
    exit();
}

// Conexión a la base de datos
require_once 'conexion.php';

try {
    $stmt = $conn->prepare("
        SELECT id, usuario, password 
        FROM usuarios 
        WHERE tpdocumento = ? AND numdocumento = ? AND usuario = ?
        LIMIT 1
    ");
    $stmt->execute([$tipo, $documento, $usuario]);
    $usuarioDB = $stmt->fetch();

    // Verificación de contraseña
    if ($usuarioDB && password_verify($password, $usuarioDB['password'])) {
        $_SESSION['usuario'] = $usuarioDB['usuario'];
        $_SESSION['id_usuario'] = $usuarioDB['id'];
        $_SESSION['show_welcome'] = true;  // Mostrar animación en inicio.php
        header('Location: inicio.php');
        exit();
    } else {
        $_SESSION['mensaje'] = '❌ Usuario o contraseña incorrectos.';
        $_SESSION['tipo'] = 'error';
        header('Location: ../index.php');
        exit();
    }

} catch (PDOException $e) {
    $_SESSION['mensaje'] = '❌ Error de conexión a la base de datos.';
    $_SESSION['tipo'] = 'error';
    header('Location: ../index.php');
    exit();
}
