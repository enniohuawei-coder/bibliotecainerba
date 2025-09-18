<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "biblioteca_inerba");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT id, tpdocumento, numdocumento, usuario FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="page-usregistrado">
    <div class="contenedor-tabla">
        <h2 class="titulo-tabla">Usuarios Registrados</h2>

        <table class="tabla-usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo Doc</th>
                    <th>N° Documento</th>
                    <th>Usuario</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($fila['id']) ?></td>
                    <td><?= htmlspecialchars($fila['tpdocumento']) ?></td>
                    <td><?= htmlspecialchars($fila['numdocumento']) ?></td>
                    <td><?= htmlspecialchars($fila['usuario']) ?></td>
                    <td>
                        <div style="display: flex; gap: 10px; justify-content: center;">
                            <form action="modificar.php" method="GET" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $fila['id'] ?>">
                                <button type="submit" class="btn-modificar">Modificar</button>
                            </form>
                            <form action="eliminar.php" method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $fila['id'] ?>">
                                <button type="submit" class="btn-eliminar">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="volver">
            <button onclick="window.location.href='../index.php'" class="btn-volver">
                Volver al Inicio
            </button>
        </div>
    </div>
</body>

</html>