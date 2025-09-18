<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}
require_once 'conexion.php';

$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$sql = "SELECT p.id, l.titulo, p.documento_estudiante, p.fecha_prestamo, p.fecha_devolucion, p.estado 
        FROM prestamos p 
        JOIN libros l ON p.id_libro = l.id";

if (!empty($busqueda)) {
    $sql .= " WHERE l.titulo LIKE ? OR p.documento_estudiante LIKE ?";
    $stmt = $conn->prepare($sql);
    $busqueda_con_comodines = '%' . $busqueda . '%';
    $stmt->execute([$busqueda_con_comodines, $busqueda_con_comodines]);
} else {
    $sql .= " ORDER BY p.fecha_prestamo DESC";
    $stmt = $conn->query($sql);
}

$prestamos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Préstamos</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>

<body class="page-historial">

    <a href="inicio.php" class="enlace-volver-inicio-historial">
        <i class="fas fa-home"></i> 
    </a>

    <main class="container">
        <h2>Historial de Préstamos</h2>

        <div id="search-bar">
          <form action="historial.php" method="get">
           <input type="text" name="busqueda" placeholder="Buscar por título o estudiante..." value="<?= htmlspecialchars($busqueda) ?>">
           <button type="submit"><i class="fas fa-search"></i> Buscar</button>
          </form>
        </div>

        <table class="styled-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Libro</th>
                    <th>Estudiante</th>
                    <th>Fecha Préstamo</th>
                    <th>Fecha Devolución</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($prestamos): ?>
                    <?php foreach ($prestamos as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['id']) ?></td>
                            <td><?= htmlspecialchars($p['titulo']) ?></td>
                            <td><?= htmlspecialchars($p['documento_estudiante']) ?></td>
                            <td><?= htmlspecialchars($p['fecha_prestamo']) ?></td>
                            <td><?= htmlspecialchars($p['fecha_devolucion'] ?? 'Pendiente') ?></td>
                            <td style="color: <?= (strtolower($p['estado']) === 'prestado') ? '#dc3545' : '#28a745'; ?>; font-weight: bold;">
                                <?= htmlspecialchars($p['estado']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No hay préstamos registrados que coincidan con la búsqueda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
    <script src="../js/script.js"></script>
</body>
</html>