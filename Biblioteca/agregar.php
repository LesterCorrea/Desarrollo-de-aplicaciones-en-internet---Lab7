<?php
require 'conexion.php';

$stmt = $conexion->prepare("INSERT INTO libros (titulo, autor, anio, editorial, especialidad, url) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssisss", $titulo, $autor, $anio, $editorial, $especialidad, $url);

$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$anio = $_POST['anio'];
$editorial = $_POST['editorial'];
$especialidad = $_POST['especialidad'];
$url = $_POST['url'];

$stmt->execute();

header("Location: listar.php");