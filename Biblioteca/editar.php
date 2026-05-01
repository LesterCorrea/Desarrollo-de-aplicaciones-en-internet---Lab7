<?php
require 'conexion.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $conexion->prepare("SELECT * FROM libros WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $libro = $resultado->fetch_assoc();
}

if (isset($_POST['id'])) {

    $stmt = $conexion->prepare("UPDATE libros SET titulo=?, autor=?, anio=?, editorial=?, especialidad=?, url=? WHERE id=?");
    $stmt->bind_param("ssisssi", $titulo, $autor, $anio, $editorial, $especialidad, $url, $id);

    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $anio = $_POST['anio'];
    $editorial = $_POST['editorial'];
    $especialidad = $_POST['especialidad'];
    $url = $_POST['url'];
    $id = $_POST['id'];

    $stmt->execute();

    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Libro</title>
</head>
<body>

<h2>Editar Libro</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $libro['id']; ?>">

    Título:<br>
    <input type="text" name="titulo" value="<?php echo $libro['titulo']; ?>" required><br><br>

    Autor:<br>
    <input type="text" name="autor" value="<?php echo $libro['autor']; ?>" required><br><br>

    Año:<br>
    <input type="number" name="anio" value="<?php echo $libro['anio']; ?>" required><br><br>

    Editorial:<br>
    <input type="text" name="editorial" value="<?php echo $libro['editorial']; ?>" required><br><br>

    Especialidad:<br>
    <input type="text" name="especialidad" value="<?php echo $libro['especialidad']; ?>" required><br><br>

    URL:<br>
    <input type="url" name="url" value="<?php echo $libro['url']; ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="listar.php">
    <button>Regresar</button>
</a>

</body>
</html>