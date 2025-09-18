<?php
session_start();
$mensaje = $_SESSION['mensaje'] ?? '';
$tipo = $_SESSION['tipo'] ?? '';
unset($_SESSION['mensaje'], $_SESSION['tipo']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ingreso usuarios registrados</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body class="page-login">
    <div class="form-container">
        <img src="img/LOGO.png" alt="Logo" class="login-logo">
        <h2>Ingreso Usuarios Registrados</h2>

        <?php if ($mensaje): ?>
            <div class="mensaje <?= $tipo ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <form action="php/validar.php" method="POST">
            <label for="tipo">Tipo de documento de identidad</label>
            <select id="tipo" name="tipo" required>
                <option value="cc">Cédula de Ciudadanía</option>
                <option value="ti">Tarjeta de Identidad</option>
                <option value="ce">Cédula de Extranjería</option>
            </select>

            <label for="documento">Número de documento:</label>
            <input type="text" id="documento" name="documento" required>

            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>

            <div class="slider">
                <div class="slide"></div>
                <div class="slide"></div>
                <div class="slide"></div>
            </div>

            <button type="submit" class="btn-primary">Ingresar</button>

            <div style="text-align: center; margin-top: 15px;">
                <button type="button" class="btn-primary" onclick="window.location.href='php/formulario.php'">
                    Registrarse
                </button>
            </div>

            <div style="text-align: center; margin-top: 10px;">
                <button type="button" class="btn-primary btn-success" onclick="window.location.href='php/usregistrado.php'">
                    Usuario Registrado
                </button>
            </div>
        </form>
    </div>

    <script>
        setTimeout(() => {
            const msg = document.querySelector('.mensaje');
            if (msg) msg.style.display = 'none';
        }, 5000);
    </script>
</body>

</html>


