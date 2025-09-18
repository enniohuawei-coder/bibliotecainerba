<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

require_once 'conexion.php';

$mensaje = '';
$tipo_mensaje = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Obtener los datos del libro
    try {
        $stmt = $conn->prepare("SELECT * FROM libros WHERE id = ?");
        $stmt->execute([$id]);
        $libro = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$libro) {
            $_SESSION['mensaje_edicion'] = "Libro no encontrado.";
            $_SESSION['tipo_mensaje'] = 'error';
            header("Location: administrar_libros.php");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['mensaje_edicion'] = "Error al cargar el libro: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
        header("Location: administrar_libros.php");
        exit();
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar la actualización del libro
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $categoria = $_POST['categoria'];
    $estado = $_POST['estado'];
    $disponibilidad = $_POST['disponibilidad'];
    $descripcion = $_POST['descripcion'];
    
    $disponible_db = ($disponibilidad === 'si') ? 1 : 0;
    
    // Lógica para subida de nueva imagen
    $ruta_imagen = $_POST['portada_actual'];
    if (isset($_FILES['portada']) && $_FILES['portada']['error'] == 0) {
        $directorio_destino_portada = '../img/portadas/';
        $nombre_archivo_portada = uniqid() . '-' . basename($_FILES['portada']['name']);
        $ruta_completa_portada = $directorio_destino_portada . $nombre_archivo_portada;
        if (move_uploaded_file($_FILES['portada']['tmp_name'], $ruta_completa_portada)) {
            $ruta_imagen = $ruta_completa_portada;
        }
    }

    // Lógica para subida de nuevo PDF
    $ruta_pdf = $_POST['pdf_actual'];
    if (isset($_FILES['archivo_pdf']) && $_FILES['archivo_pdf']['error'] == 0) {
        $directorio_destino_pdf = '../libros_pdf/';
        $nombre_archivo_pdf = uniqid() . '-' . basename($_FILES['archivo_pdf']['name']);
        $ruta_completa_pdf = $directorio_destino_pdf . $nombre_archivo_pdf;
        if (move_uploaded_file($_FILES['archivo_pdf']['tmp_name'], $ruta_completa_pdf)) {
            $ruta_pdf = $ruta_completa_pdf;
        }
    }

    try {
        $stmt = $conn->prepare("UPDATE libros SET titulo = ?, autor = ?, categoria = ?, estado = ?, disponible = ?, portada_url = ?, descripcion = ?, archivo_pdf = ? WHERE id = ?");
        if ($stmt->execute([$titulo, $autor, $categoria, $estado, $disponible_db, $ruta_imagen, $descripcion, $ruta_pdf, $id])) {
            $_SESSION['mensaje_edicion'] = "Libro actualizado correctamente.";
            $_SESSION['tipo_mensaje'] = 'success';
        } else {
            $_SESSION['mensaje_edicion'] = "Error al actualizar el libro.";
            $_SESSION['tipo_mensaje'] = 'error';
        }
    } catch (PDOException $e) {
        $_SESSION['mensaje_edicion'] = "Error de base de datos: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
    }
    header("Location: administrar_libros.php");
    exit();
} else {
    header("Location: administrar_libros.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Libro: <?= htmlspecialchars($libro['titulo']) ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="page-editar-libro">
    <?php include 'menu.php'; ?>

    <main class="container form-container-registro">
        <h2>Editar Libro</h2>
        <form action="editar_libro.php" method="POST" enctype="multipart/form-data" class="formulario-registro-grid">
            <input type="hidden" name="id" value="<?= htmlspecialchars($libro['id']) ?>">
            <input type="hidden" name="portada_actual" value="<?= htmlspecialchars($libro['portada_url']) ?>">
            <input type="hidden" name="pdf_actual" value="<?= htmlspecialchars($libro['archivo_pdf']) ?>">

            <div class="column-left">
                <div class="form-group">
                    <label for="titulo">Título:</label>
                    <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="autor">Autor:</label>
                    <input type="text" id="autor" name="autor" value="<?= htmlspecialchars($libro['autor']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="categoria">Categoría:</label>
                    <select id="categoria" name="categoria" required>
                        <option value="" disabled>Escoge la categoría</option>
                        <option value="Ciencia" <?= $libro['categoria'] === 'Ciencia' ? 'selected' : '' ?>>Ciencia</option>
                        <option value="Ciencia Ficción" <?= $libro['categoria'] === 'Ciencia Ficción' ? 'selected' : '' ?>>Ciencia Ficción</option>
                        <option value="Educación" <?= $libro['categoria'] === 'Educación' ? 'selected' : '' ?>>Educación</option>
                        <option value="Fantasía" <?= $libro['categoria'] === 'Fantasía' ? 'selected' : '' ?>>Fantasía</option>
                        <option value="Ficción" <?= $libro['categoria'] === 'Ficción' ? 'selected' : '' ?>>Ficción</option>
                        <option value="Historia" <?= $libro['categoria'] === 'Historia' ? 'selected' : '' ?>>Historia</option>
                        <option value="Romance" <?= $libro['categoria'] === 'Romance' ? 'selected' : '' ?>>Romance</option>
                        <option value="Salud" <?= $libro['categoria'] === 'Salud' ? 'selected' : '' ?>>Salud</option>
                    </select>
                </div>
            </div>
            
            <div class="column-right">
                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <input type="text" id="estado" name="estado" value="<?= htmlspecialchars($libro['estado']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="disponibilidad">Disponibilidad:</label>
                    <select id="disponibilidad" name="disponibilidad" required>
                        <option value="si" <?= $libro['disponible'] == 1 ? 'selected' : '' ?>>Sí</option>
                        <option value="no" <?= $libro['disponible'] == 0 ? 'selected' : '' ?>>No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="portada">Portada (actual: <a href="<?= htmlspecialchars($libro['portada_url']) ?>" target="_blank">Ver</a>):</label>
                    <input type="file" id="portada" name="portada" accept="image/*">
                </div>
            </div>
        
            <div class="form-group full-width">
                <label for="descripcion">Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="4"><?= htmlspecialchars($libro['descripcion']) ?></textarea>
            </div>

            <div class="form-group full-width">
                <label for="archivo_pdf">Archivo PDF (actual: <a href="<?= htmlspecialchars($libro['archivo_pdf']) ?>" target="_blank">Ver</a>):</label>
                <input type="file" id="archivo_pdf" name="archivo_pdf" accept=".pdf">
            </div>
            
            <div class="form-group full-width form-actions">
                <button type="submit" class="btn-submit">Guardar Cambios</button>
                <a href="administrar_libros.php" class="btn-cancel">Cancelar</a>
            </div>
        </form>
    </main>
    <script src="../js/script.js"></script>
</body>
</html>