<?php
// Incluye el archivo de conexión a la base de datos
require_once 'conexion.php';
session_start();

// Verifica si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoge los datos del formulario de manera segura
    $nombre_completo = trim($_POST['nombre_completo']);
    $documento_identidad = trim($_POST['documento_identidad']); 
    $numero_telefono = trim($_POST['numero_telefono']);
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);
    $tipo_usuario = $_POST['tipo_usuario'];

    // Valida que los campos no estén vacíos
    if (!empty($nombre_completo) && !empty($documento_identidad) && !empty($numero_telefono) && !empty($correo) && !empty($direccion) && !empty($tipo_usuario)) {
        try {
            $stmt = $conn->prepare("INSERT INTO estudiantes (nombre_completo, documento_identidad, numero_telefono, correo, direccion, tipo_usuario) VALUES (?, ?, ?, ?, ?, ?)");
            
            $stmt->bindParam(1, $nombre_completo);
            $stmt->bindParam(2, $documento_identidad);
            $stmt->bindParam(3, $numero_telefono);
            $stmt->bindParam(4, $correo);
            $stmt->bindParam(5, $direccion);
            $stmt->bindParam(6, $tipo_usuario);

            $stmt->execute();
            
            // Si el registro es exitoso, guarda el mensaje en la sesión y redirige a inicio.php
            $_SESSION['mensaje'] = "✅ Usuario registrado correctamente.";
            $_SESSION['tipo'] = "success";
            header("Location: inicio.php");
            exit();

        } catch (PDOException $e) {
            // Manejo de errores en caso de que falle la inserción
            if ($e->getCode() == '23000') { // Error de entrada duplicada (UNIQUE)
                $mensaje = "<p class='error-message'>❌ Error: El correo electrónico o el documento de identidad ya están registrados.</p>";
            } else {
                $mensaje = "<p class='error-message'>❌ Error al registrar el usuario: " . $e->getMessage() . "</p>";
            }
        }
    } else {
        $mensaje = "<p class='error-message'>❌ Por favor, completa todos los campos.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuarios - Biblioteca Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body class="usuarios-page">

 <a href="inicio.php" class="enlace-volver-inicio-historial">
        <i class="fas fa-home"></i> 
    </a>
    
    <div class="form-wrapper">
        <div class="form-container">
            <h2 class="form-title"><i class="fas fa-user-plus"></i> Registrar Nuevo Usuario</h2>
            <?php 
                if (isset($mensaje)) {
                    echo $mensaje;
                }
            ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="user-form">
                <div class="form-grid">
                    <div class="input-group">
                        <label for="nombre_completo">Nombre Completo:</label>
                        <input type="text" id="nombre_completo" name="nombre_completo" required>
                    </div>

                    <div class="input-group">
                        <label for="documento_identidad">Documento de Identidad:</label>
                        <input type="text" id="documento_identidad" name="documento_identidad" required>
                    </div>

                    <div class="input-group">
                        <label for="numero_telefono">Número de Teléfono:</label>
                        <input type="tel" id="numero_telefono" name="numero_telefono" required>
                    </div>

                    <div class="input-group">
                        <label for="correo">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" required>
                    </div>

                    <div class="input-group">
                        <label for="direccion">Dirección:</label>
                        <input type="text" id="direccion" name="direccion" required>
                    </div>

                    <div class="input-group">
                        <label for="tipo_usuario">Tipo de Usuario:</label>
                        <select id="tipo_usuario" name="tipo_usuario" required>
                            <option value="" disabled selected>Selecciona una opción</option>
                            <option value="estudiante">Estudiante</option>
                            <option value="profesor">Profesor</option>
                            <option value="personal">Personal</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Registrar Usuario</button>
            </form>
        </div>
    </div>
    
    <script>
        // Ocultar mensajes de error después de 2 segundos
        const errorMessage = document.querySelector('.error-message');
        if (errorMessage) {
            setTimeout(() => {
                errorMessage.style.display = 'none';
            }, 2000); 
        }
    </script>
</body>
</html>