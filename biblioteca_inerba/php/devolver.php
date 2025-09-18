<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Devolver Libro</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="page-devolver">

    <a href="inicio.php" class="enlace-volver-inicio">
    <i class="fas fa-home"></i> 
    </a>
    
    <div class="form-devolver-container">
        <h2>Devolver Libro</h2>
        <form action="procesar_devolucion.php" method="POST">

           <div class="form-group">
                <label for="documento_estudiante">Documento del estudiante:</label>
                <input type="text" id="documento_estudiante" name="documento_estudiante" required>
            </div>
 
            <div class="form-group">
                <label for="id_prestamo">ID del préstamo:</label>
                <input type="text" id="id_prestamo" name="id_prestamo" required>
            </div>
            
            <div class="form-group">
                <label for="fecha_devolucion">Fecha de devolución:</label>
                <input type="date" id="fecha_devolucion" name="fecha_devolucion" required>
            </div>
            
            <button type="submit" class="btn-devolver">Registrar devolución</button>
        </form>
    </div>
</body>

</html>