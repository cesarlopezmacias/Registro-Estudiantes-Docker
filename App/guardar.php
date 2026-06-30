<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$carrera = $_POST['carrera'];

$sql = "INSERT INTO estudiantes(nombre,edad,carrera)
VALUES('$nombre','$edad','$carrera')";

if($conexion->query($sql)==TRUE){

    header("Location: index.php");

}else{

    echo "Error: ".$conexion->error;

}

?>