<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recopilar datos del formulario
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $categoria = $_POST['categoria'];
    $estado = $_POST['estado'];
    $disponibilidad = $_POST['disponibilidad'];
    $descripcion = $_POST['descripcion']; 
    
    $disponible_db = ($disponibilidad === 'si') ? 1 : 0;

    // 2. Lógica para la subida de la imagen
    $ruta_imagen = null;
    if (isset($_FILES['portada']) && $_FILES['portada']['error'] == 0) {
        $directorio_destino_portada = '../img/portadas/';
        
        if (!is_dir($directorio_destino_portada)) {
            mkdir($directorio_destino_portada, 0775, true);
        }

        $nombre_archivo_portada = uniqid() . '-' . basename($_FILES['portada']['name']);
        $ruta_completa_portada = $directorio_destino_portada . $nombre_archivo_portada;

        if (move_uploaded_file($_FILES['portada']['tmp_name'], $ruta_completa_portada)) {
            $ruta_imagen = $ruta_completa_portada;
        } else {
            $_SESSION['mensaje'] = "Error al subir la imagen. Por favor, intenta de nuevo.";
            $_SESSION['tipo_mensaje'] = 'error';
            header("Location: registrar_libro.php");
            exit();
        }
    }
    
    // 3. Lógica para la subida del archivo PDF
    $ruta_pdf = null;
    if (isset($_FILES['archivo_pdf']) && $_FILES['archivo_pdf']['error'] == 0) {
        $directorio_destino_pdf = '../libros_pdf/';

        if (!is_dir($directorio_destino_pdf)) {
            if (!mkdir($directorio_destino_pdf, 0775, true)) {
                $_SESSION['mensaje'] = "Error: No se pudo crear el directorio de destino para el PDF.";
                $_SESSION['tipo_mensaje'] = 'error';
                header("Location: registrar_libro.php");
                exit();
            }
        }
        
        $nombre_archivo_pdf = uniqid() . '-' . basename($_FILES['archivo_pdf']['name']);
        $ruta_completa_pdf = $directorio_destino_pdf . $nombre_archivo_pdf;
        
        if (move_uploaded_file($_FILES['archivo_pdf']['tmp_name'], $ruta_completa_pdf)) {
            $ruta_pdf = $ruta_completa_pdf;
        } else {
            $_SESSION['mensaje'] = "Error al subir el archivo PDF. Asegúrate de que los permisos de la carpeta 'libros_pdf' sean correctos.";
            $_SESSION['tipo_mensaje'] = 'error';
            header("Location: registrar_libro.php");
            exit();
        }
    }

    // 4. Iniciar la transacción de la base de datos
    try {
        $conn->beginTransaction();

        // 5. Verificar si el libro ya existe
        $stmt_check_libro = $conn->prepare("SELECT id FROM libros WHERE titulo = ? AND autor = ?");
        $stmt_check_libro->execute([$titulo, $autor]);
        $libro_existente = $stmt_check_libro->fetch();

        if ($libro_existente) {
            $conn->rollBack();
            $_SESSION['mensaje'] = "El libro con el título '{$titulo}' y autor '{$autor}' ya está registrado.";
            $_SESSION['tipo_mensaje'] = 'error';
            header("Location: registrar_libro.php");
            exit();
        }

        // 6. Verificar y/o crear la categoría
        $stmt_check_categoria = $conn->prepare("SELECT id FROM generos WHERE nombre = ?");
        $stmt_check_categoria->execute([$categoria]);
        $genero_existente = $stmt_check_categoria->fetch();

        if (!$genero_existente) {
            $stmt_insert_categoria = $conn->prepare("INSERT INTO generos (nombre) VALUES (?)");
            $stmt_insert_categoria->execute([$categoria]);
        }
        
        // 7. Insertar el nuevo libro en la base de datos
        $stmt_insert_libro = $conn->prepare("INSERT INTO libros (titulo, autor, categoria, estado, disponible, portada_url, descripcion, archivo_pdf) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt_insert_libro->execute([$titulo, $autor, $categoria, $estado, $disponible_db, $ruta_imagen, $descripcion, $ruta_pdf])) {
            $conn->commit();
            $_SESSION['mensaje'] = "¡El libro, la categoría y el archivo PDF se han registrado correctamente!";
            $_SESSION['tipo_mensaje'] = 'success';
            header("Location: inicio.php");
            exit();
        } else {
            $conn->rollBack();
            $_SESSION['mensaje'] = "Error al registrar el libro. Por favor, intenta de nuevo.";
            $_SESSION['tipo_mensaje'] = 'error';
            header("Location: registrar_libro.php");
            exit();
        }
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['mensaje'] = "Error de base de datos: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
        header("Location: registrar_libro.php");
        exit();
    }
}
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = $_SESSION['tipo_mensaje'];
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Libro</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="page-registrar-libro">

    <?php include 'menu.php'; ?>

    <a href="inicio.php" class="enlace-volver-inicio">
    <i class="fas fa-home"></i> 
    </a>


    <main class="container form-container-registro">
        <h2>Registrar Nuevo Libro</h2>

        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <form action="registrar_libro.php" method="POST" enctype="multipart/form-data" class="formulario-registro-grid">
            <div class="column-left">
                <div class="form-group">
                    <label for="titulo">Título:</label>
                    <input type="text" id="titulo" name="titulo" required>
                </div>
                <div class="form-group">
                    <label for="autor">Autor:</label>
                    <input type="text" id="autor" name="autor" required>
                </div>
                <div class="form-group">
                    <label for="categoria">Categoría:</label>
                    <select id="categoria" name="categoria" required>
                        <option value="" disabled selected>Escoge la categoría</option>
                        <option value="Ciencia">Ciencia</option>
                        <option value="Ciencia Ficción">Ciencia Ficción</option>
                        <option value="Educación">Educación</option>
                        <option value="Fantasía">Fantasía</option>
                        <option value="Ficción">Ficción</option>
                        <option value="Historia">Historia</option>
                        <option value="Romance">Romance</option>
                        <option value="Salud">Salud</option>
                    </select>
                </div>
            </div>
            
            <div class="column-right">
                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <input type="text" id="estado" name="estado" required>
                </div>
                <div class="form-group">
                    <label for="disponibilidad">Disponibilidad:</label>
                    <select id="disponibilidad" name="disponibilidad" required>
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="portada">Portada:</label>
                    <input type="file" id="portada" name="portada" accept="image/*">
                </div>
            </div>
        
            <div class="form-group full-width">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="4"></textarea>
            </div>

            <div class="form-group full-width">
                <label for="archivo_pdf">Archivo PDF:</label>
                <input type="file" id="archivo_pdf" name="archivo_pdf" accept=".pdf">
            </div>
            
            <div class="form-group full-width form-actions">
                <button type="submit" class="btn-submit">Registrar Libro</button>
            </div>
        </form>
    </main>
    <script src="../js/script.js"></script>
</body>
</html>