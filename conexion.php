<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "ctrl_store_db";

$conexion = mysqli_connect($servidor, $usuario, $clave, $bd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>