<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="page-registro">
    <div class="form-container">
        <form action="guardar.php" method="POST">
            <h2>Registro de Usuario</h2>

            <label for="tpdocumento">Tipo de Documento:</label>
            <select name="tpdocumento" required>
                <option value="">--Seleccione--</option>
                <option value="CC">Cédula de Ciudadanía</option>
                <option value="TI">Tarjeta de Identidad</option>
                <option value="CE">Cédula de Extranjería</option>
            </select>

            <label for="numdocumento">Número de Documento:</label>
            <input type="text" name="numdocumento" required>

            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" required>

            <label for="password">Contraseña:</label>
            <input type="password" name="password" required>

            <input type="submit" name="registrar" value="Registrar" class="btn-primary">
        </form>
    </div>
</body>

</html>
