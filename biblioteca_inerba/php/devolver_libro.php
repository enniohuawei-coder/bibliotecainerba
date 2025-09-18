<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

if (isset($_GET['id_prestamo'])) {
    $id_prestamo = $_GET['id_prestamo'];

    try {
        $conn->beginTransaction();

        // 1. Obtener el ID del libro del préstamo
        $stmt_get_libro = $conn->prepare("SELECT id_libro FROM prestamos WHERE id = ?");
        $stmt_get_libro->execute([$id_prestamo]);
        $libro = $stmt_get_libro->fetch(PDO::FETCH_ASSOC);

        if ($libro) {
            $id_libro = $libro['id_libro'];

            // 2. Actualizar el estado del préstamo a 'devuelto'
            $stmt_update_prestamo = $conn->prepare("UPDATE prestamos SET estado = 'devuelto' WHERE id = ?");
            $stmt_update_prestamo->execute([$id_prestamo]);

            // 3. Actualizar la disponibilidad del libro a 'disponible'
            $stmt_update_libro = $conn->prepare("UPDATE libros SET disponible = 1 WHERE id = ?");
            $stmt_update_libro->execute([$id_libro]);

            $conn->commit();
            $_SESSION['mensaje'] = "¡Libro devuelto correctamente!";
            $_SESSION['tipo_mensaje'] = 'success';
        } else {
            $conn->rollBack();
            $_SESSION['mensaje'] = "Error: Préstamo no encontrado.";
            $_SESSION['tipo_mensaje'] = 'error';
        }
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['mensaje'] = "Error al procesar la devolución: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
    }
} else {
    $_SESSION['mensaje'] = "Error: ID de préstamo no especificado.";
    $_SESSION['tipo_mensaje'] = 'error';
}

header("Location: ver_prestamos.php"); // Redirige a una página para ver los préstamos
exit();
?>