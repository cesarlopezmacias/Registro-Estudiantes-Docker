<?php

$servidor = "mysql";

$usuario = "cesar";

$password = "123456";

$basedatos = "universidad";

$conexion = new mysqli($servidor,$usuario,$password,$basedatos);

if($conexion->connect_error){

die("Error de conexión: ".$conexion->connect_error);

}

?>