<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "biblioteca_inerba");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 1. Validar el ID para mayor seguridad
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Si el ID no es válido, redirigir o mostrar un error
if (!$id) {
    // Redirigir a la página de usuarios o a una de error
    header("Location: usregistrado.php?error=id_invalido");
    exit();
}

// Obtener datos del usuario
$stmt = $conexion->prepare("SELECT tpdocumento, numdocumento, usuario FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

// 2. Manejo de errores mejorado
if ($resultado->num_rows === 0) {
    // Si el usuario no se encuentra, redirigir
    header("Location: usregistrado.php?error=usuario_no_encontrado");
    exit();
}

$usuario = $resultado->fetch_assoc();
$stmt->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="page-modificar">
    <div class="form-container">
        <h2>Modificar Usuario</h2>
        <form action="modificar_guardar.php" method="POST" class="formulario-modificar">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

            <div class="form-group">
                <label for="tpdocumento">Tipo de Documento:</label>
                <select name="tpdocumento" id="tpdocumento" required>
                    <option value="cc" <?= $usuario['tpdocumento'] == 'cc' ? 'selected' : '' ?>>Cédula de Ciudadanía</option>
                    <option value="ti" <?= $usuario['tpdocumento'] == 'ti' ? 'selected' : '' ?>>Tarjeta de Identidad</option>
                    <option value="ce" <?= $usuario['tpdocumento'] == 'ce' ? 'selected' : '' ?>>Cédula de Extranjería</option>
                </select>
            </div>

            <div class="form-group">
                <label for="numdocumento">Número de Documento:</label>
                <input type="text" name="numdocumento" id="numdocumento" value="<?= htmlspecialchars($usuario['numdocumento']) ?>" required>
            </div>

            <div class="form-group">
                <label for="usuario">Nombre de Usuario:</label>
                <input type="text" name="usuario" id="usuario" value="<?= htmlspecialchars($usuario['usuario']) ?>" required>
            </div>

            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" name="contrasena" id="contrasena" placeholder="Dejar en blanco si no se cambia">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-base btn-success">Guardar Cambios</button>
                <a href="usregistrado.php" class="btn-base btn-danger">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>