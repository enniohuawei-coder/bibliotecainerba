<?php
session_start();
require_once 'conexion.php';

$id = $_GET['id'] ?? '';
$conn->prepare("DELETE FROM libros WHERE id = ?")->execute([$id]);
header("Location: libros.php");
exit();