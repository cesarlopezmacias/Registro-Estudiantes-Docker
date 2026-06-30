<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Registro de Estudiantes</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="contenedor">

<h1>Registro de Estudiantes</h1>

<form action="guardar.php" method="POST">

<label>Nombre</label>

<input type="text" name="nombre" required>

<label>Edad</label>

<input type="number" name="edad" required>

<label>Carrera</label>

<input type="text" name="carrera" required>

<button type="submit">

Guardar

</button>

</form>
<hr>

<h2>Estudiantes Registrados</h2>

<table>

<tr>

<th>ID</th>

<th>Nombre</th>

<th>Edad</th>

<th>Carrera</th>

<th>Acciones</th>

</tr>

<?php

include("conexion.php");

$sql="SELECT * FROM estudiantes";

$resultado=$conexion->query($sql);

while($fila=$resultado->fetch_assoc()){

?>

<tr>

<td><?php echo $fila['id']; ?></td>

<td><?php echo $fila['nombre']; ?></td>

<td><?php echo $fila['edad']; ?></td>

<td><?php echo $fila['carrera']; ?></td>

<td>

<a
href="eliminar.php?id=<?php echo $fila['id'];?>"
onclick="return confirm('¿Desea eliminar este estudiante?')">

 Eliminar

</a>

</td>

</tr>

<?php

}

?>

</table>
</div>

</body>

</html>