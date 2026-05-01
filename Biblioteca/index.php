<!DOCTYPE html>
<html>
<head>
    <title>Biblioteca Digital - TECSUP</title>
</head>
<body>

<h1>Biblioteca Digital TECSUP</h1>

<h2>Agregar Libro</h2>

<form action="agregar.php" method="POST">
    <label>Título:</label><br>
    <input type="text" name="titulo" required><br><br>

    <label>Autor:</label><br>
    <input type="text" name="autor" required><br><br>

    <label>Año:</label><br>
    <input type="number" name="anio" required><br><br>

    <label>Editorial:</label><br>
    <input type="text" name="editorial" required><br><br>

    <label>Especialidad:</label><br>
    <input type="text" name="especialidad" required><br><br>

    <label>URL del libro digital:</label><br>
    <input type="url" name="url" required><br><br>

    <button type="submit">Guardar Libro</button>
</form>

<hr>

<a href="listar.php">
    <button>Ver Catálogo de Libros</button>
</a>

</body>
</html>