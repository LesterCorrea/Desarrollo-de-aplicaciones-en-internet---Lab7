<?php
require 'conexion.php';

$resultado = $conexion->query("SELECT * FROM libros");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Catálogo de Libros</title>
</head>
<body>

<h1>Catálogo de Libros</h1>

<?php
if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<h3>" . $fila['titulo'] . "</h3>";
        echo "Autor: " . $fila['autor'] . "<br>";
        echo "Año: " . $fila['anio'] . "<br>";
        echo "Editorial: " . $fila['editorial'] . "<br>";
        echo "Especialidad: " . $fila['especialidad'] . "<br>";
        echo "<br>";
        echo "<a href='" . $fila['url'] . "' target='_blank'><button>Leer Libro</button></a><br><br>";

        echo "<a href='editar.php?id=" . $fila['id'] . "'><button>Editar</button></a> | ";
        echo "<a href='eliminar.php?id=" . $fila['id'] . "' onclick='return confirm(\"¿Seguro que deseas eliminar este libro?\")'><button>Eliminar</button></a>";

        echo "<hr>";
    }

} else {
    echo "<p><strong>No hay libros registrados en el catálogo.</strong></p>";
}
?>

<br>
<a href="index.php">
    <button>Regresar</button>
</a>

</body>
</html>