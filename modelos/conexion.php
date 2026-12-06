<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$basedatos = "ctrl_store_db";

$conexion = mysqli_connect($servidor, $usuario, $clave, $basedatos) or die("No se conecto a mysql");
mysqli_select_db($conexion, $basedatos) or die("No se conecto a la base de datos ctrl_store_db");
mysqli_set_charset($conexion, "utf8");
?>