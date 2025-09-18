<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$documento = $_POST['documento_estudiante'] ?? '';
$id_libro = $_POST['id_libro'] ?? '';
$fecha = $_POST['fecha_prestamo'] ?? '';

if (empty($documento) || empty($id_libro) || empty($fecha)) {
    $_SESSION['mensaje'] = 'Todos los campos son obligatorios.';
    $_SESSION['tipo'] = 'error';
    header("Location: prestamo.php");
    exit();
}

try {
    // 1. Verificar si el libro ya está prestado (disponible = 0)
    $stmt_check = $conn->prepare("SELECT disponible FROM libros WHERE id = ?");
    $stmt_check->execute([$id_libro]);
    $libro_disponible = $stmt_check->fetchColumn();

    if ($libro_disponible === false) {
        // El libro no existe en la base de datos
        $_SESSION['mensaje'] = 'El ID de libro proporcionado no existe.';
        $_SESSION['tipo'] = 'error';
        header("Location: prestamo.php");
        exit();
    } elseif ($libro_disponible == 0) {
        // El libro ya está prestado
        $_SESSION['mensaje'] = 'Este libro ya está prestado y no se puede registrar un nuevo préstamo.';
        $_SESSION['tipo'] = 'error';
        header("Location: prestamo.php");
        exit();
    }

    // Si llegamos aquí, el libro existe y está disponible.
    // Iniciar una transacción para asegurar que ambas operaciones se completen
    $conn->beginTransaction();

    // 2. Insertar préstamo
    $stmt_prestamo = $conn->prepare("INSERT INTO prestamos (documento_estudiante, id_libro, fecha_prestamo) VALUES (?, ?, ?)");
    $stmt_prestamo->execute([$documento, $id_libro, $fecha]);

    // 3. Marcar el libro como no disponible
    $stmt_libro = $conn->prepare("UPDATE libros SET disponible = 0 WHERE id = ?");
    $stmt_libro->execute([$id_libro]);

    // Si todo fue bien, confirmar la transacción
    $conn->commit();

    $_SESSION['mensaje'] = 'Préstamo registrado correctamente.';
    $_SESSION['tipo'] = 'exito';
    header("Location: inicio.php");
    exit();

} catch (PDOException $e) {
    // Si algo falla, revertir los cambios
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    $_SESSION['mensaje'] = 'Error al registrar el préstamo: ' . $e->getMessage();
    $_SESSION['tipo'] = 'error';
    header("Location: prestamo.php");
    exit();
} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    $_SESSION['mensaje'] = 'Ha ocurrido un error inesperado.';
    $_SESSION['tipo'] = 'error';
    header("Location: prestamo.php");
    exit();
}