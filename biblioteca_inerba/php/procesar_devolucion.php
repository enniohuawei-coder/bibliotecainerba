<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$id_prestamo = $_POST['id_prestamo'] ?? '';
$fecha_devolucion = $_POST['fecha_devolucion'] ?? '';
$documento_estudiante = $_POST['documento_estudiante'] ?? ''; // <--- Captura el documento del estudiante

if (empty($id_prestamo) || empty($fecha_devolucion) || empty($documento_estudiante)) {
    $_SESSION['mensaje'] = 'Todos los campos son obligatorios.';
    $_SESSION['tipo'] = 'error';
    header("Location: devolver.php");
    exit();
}

try {
    $conn->beginTransaction();

    // 1. Verificar si el préstamo existe y si el libro no ha sido devuelto ya.
    // Incluimos el documento_estudiante en la consulta para mayor seguridad.
    $stmt_prestamo = $conn->prepare("SELECT id_libro, documento_estudiante FROM prestamos WHERE id = ? AND estado = 'prestado'");
    $stmt_prestamo->execute([$id_prestamo]);
    $prestamo = $stmt_prestamo->fetch();

    if (!$prestamo) {
        $conn->rollBack();
        $_SESSION['mensaje'] = 'Error: No se encontró un préstamo activo con ese ID o el libro ya fue devuelto.';
        $_SESSION['tipo'] = 'error';
        header("Location: devolver.php");
        exit();
    }
    
    // 2. Actualizar el registro del préstamo con la fecha de devolución y el nuevo estado.
    $stmt_update_prestamo = $conn->prepare("UPDATE prestamos SET fecha_devolucion = ?, estado = 'devuelto' WHERE id = ?");
    $stmt_update_prestamo->execute([$fecha_devolucion, $id_prestamo]);

    // 3. Marcar el libro como disponible en la tabla de libros.
    $id_libro = $prestamo['id_libro'];
    $stmt_update_libro = $conn->prepare("UPDATE libros SET disponible = 1 WHERE id = ?");
    $stmt_update_libro->execute([$id_libro]);
    
    // 4. Insertar un nuevo registro en la tabla de devoluciones. <--- NUEVA INSERCIÓN
    $stmt_insert_devolucion = $conn->prepare("INSERT INTO devoluciones (id_prestamo, fecha_devolucion, documento_estudiante) VALUES (?, ?, ?)");
    $stmt_insert_devolucion->execute([$id_prestamo, $fecha_devolucion, $documento_estudiante]);

    $conn->commit();

    $_SESSION['mensaje'] = 'Devolución registrada correctamente y libro disponible de nuevo.';
    $_SESSION['tipo'] = 'exito';
    header("Location: inicio.php");
    exit();
} catch (PDOException $e) {
    $conn->rollBack();
    $_SESSION['mensaje'] = 'Error al registrar la devolución: ' . $e->getMessage();
    $_SESSION['tipo'] = 'error';
    header("Location: devolver.php");
    exit();
}