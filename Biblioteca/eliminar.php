<?php
require 'conexion.php';

$stmt = $conexion->prepare("DELETE FROM libros WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();

header("Location: listar.php");