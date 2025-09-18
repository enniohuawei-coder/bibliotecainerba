<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$mensaje = '';
$tipo_mensaje = '';
$transaction_started = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $documento_estudiante = $_POST['documento_estudiante'];
    $id_libro = $_POST['id_libro'];
    $fecha_prestamo = $_POST['fecha_prestamo'];
    $fecha_devolucion = $_POST['fecha_devolucion'];
    
    // Se define el estado del préstamo como 'prestado'
    $estado_prestamo = 'prestado';

    try {
        // Inicia la transacción
        $conn->beginTransaction();
        $transaction_started = true;
        
        // 1. Verificar si el estudiante ya tiene un libro prestado con el estado 'prestado'
        $stmt_check_prestamos = $conn->prepare("SELECT COUNT(*) FROM prestamos WHERE documento_estudiante = ? AND estado = 'prestado'");
        $stmt_check_prestamos->execute([$documento_estudiante]);
        $prestamos_activos = $stmt_check_prestamos->fetchColumn();

        if ($prestamos_activos > 0) {
            $conn->rollBack();
            $_SESSION['mensaje'] = "Error: El usuario ya tiene un libro prestado. Solo se puede prestar un libro por persona.";
            $_SESSION['tipo'] = 'error';
            header("Location: prestamo.php");
            exit();
        }

        // 2. Verificar la disponibilidad del libro
        $stmt_check_libro = $conn->prepare("SELECT disponible FROM libros WHERE id = ?");
        $stmt_check_libro->execute([$id_libro]);
        $libro_disponibilidad = $stmt_check_libro->fetch(PDO::FETCH_ASSOC);

        if (!$libro_disponibilidad || $libro_disponibilidad['disponible'] == 0) {
            $conn->rollBack();
            $_SESSION['mensaje'] = "Error: El libro ya se encuentra prestado.";
            $_SESSION['tipo'] = 'error';
            header("Location: prestamo.php");
            exit();
        }
        
        // 3. Insertar el nuevo préstamo
        $stmt_prestamo = $conn->prepare("INSERT INTO prestamos (documento_estudiante, id_libro, fecha_prestamo, fecha_devolucion, estado) VALUES (?, ?, ?, ?, ?)");
        
        if (!$stmt_prestamo->execute([$documento_estudiante, $id_libro, $fecha_prestamo, $fecha_devolucion, $estado_prestamo])) {
            throw new Exception("Error al insertar el préstamo.");
        }

        // 4. Actualizar la disponibilidad del libro
        $stmt_update_libro = $conn->prepare("UPDATE libros SET disponible = 0 WHERE id = ?");
        
        if (!$stmt_update_libro->execute([$id_libro])) {
            throw new Exception("Error al actualizar la disponibilidad del libro.");
        }

        $conn->commit();
        $_SESSION['mensaje'] = "¡Préstamo registrado correctamente!";
        $_SESSION['tipo'] = 'exito';
        header("Location: inicio.php");
        exit();
        
    } catch (Exception $e) {
        if ($transaction_started) {
            $conn->rollBack();
        }
        $_SESSION['mensaje'] = "Error al registrar el préstamo: " . $e->getMessage();
        $_SESSION['tipo'] = 'error';
        header("Location: prestamo.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Préstamo</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="page-prestamo">
    <?php include 'menu.php'; ?>

    <a href="inicio.php" class="enlace-volver-inicio">
    <i class="fas fa-home"></i> 
    </a>

    <div class="form-container">
        <h2>Registrar Préstamo</h2>

        <div class="nota-prestamo">
            <p><i class="fas fa-info-circle"></i> El tiempo de devolución es de **20 días** y solo se puede prestar un libro por persona.</p>
        </div>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="mensaje-alerta <?php echo $_SESSION['tipo']; ?>">
                <?php if ($_SESSION['tipo'] === 'exito'): ?>
                    <i class="fa-solid fa-circle-check"></i>
                <?php else: ?>
                    <i class="fa-solid fa-circle-xmark"></i>
                <?php endif; ?>
                <p><?php echo $_SESSION['mensaje']; ?></p>
            </div>
            <?php
            unset($_SESSION['mensaje']);
            unset($_SESSION['tipo']);
            ?>
        <?php endif; ?>
        
        <form action="prestamo.php" method="POST">
            <div class="form-group">
                <label for="documento_estudiante">Documento del estudiante:</label>
                <input type="text" id="documento_estudiante" name="documento_estudiante" required>
            </div>

            <div class="form-group">
                <label for="id_libro">ID del libro:</label>
                <input type="text" id="id_libro" name="id_libro" required>
            </div>

            <div class="form-group">
                <label for="fecha_prestamo">Fecha de préstamo:</label>
                <input type="date" id="fecha_prestamo" name="fecha_prestamo" required>
            </div>

            <div class="form-group">
                <label for="fecha_devolucion">Fecha de Devolución:</label>
                <input type="date" id="fecha_devolucion" name="fecha_devolucion" required>
            </div>
            
            <button type="submit" class="btn-submit">Guardar préstamo</button>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alertMessage = document.querySelector('.mensaje-alerta');
            if (alertMessage) {
                setTimeout(() => {
                    alertMessage.style.opacity = 0;
                    setTimeout(() => {
                        alertMessage.style.display = 'none';
                    }, 500);
                }, 4000);
            }

            // Lógica para automatizar la fecha de devolución
            const fechaPrestamoInput = document.getElementById('fecha_prestamo');
            const fechaDevolucionInput = document.getElementById('fecha_devolucion');

            fechaPrestamoInput.addEventListener('change', () => {
                const fechaPrestamo = new Date(fechaPrestamoInput.value);
                if (fechaPrestamo) {
                    fechaPrestamo.setDate(fechaPrestamo.getDate() + 20); // Agrega 20 días
                    
                    const anio = fechaPrestamo.getFullYear();
                    const mes = (fechaPrestamo.getMonth() + 1).toString().padStart(2, '0');
                    const dia = fechaPrestamo.getDate().toString().padStart(2, '0');
                    
                    const fechaDevolucion = `${anio}-${mes}-${dia}`;
                    fechaDevolucionInput.value = fechaDevolucion;
                }
            });
        });
    </script>
</body>
</html>