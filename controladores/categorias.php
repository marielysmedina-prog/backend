<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");

require_once('../modelos/conexion.php');
require_once('../modelos/categorias.php');

$control = $_GET['control'];
$categorias = new Categorias($conexion);

switch($control){
    case 'consulta':
        $vec = $categorias->consulta();
    break;
    case 'insertar':
        $json = file_get_contents('php://input');
        $params = json_decode($json);

        $vec = $categorias->insertar($params);
    break;
    case 'editar':
        $json = file_get_contents('php://input');
        $id = $_GET['id'];
        $params = json_decode($json);

        $vec = $categorias->editar($id, $params);
    break;
    case 'eliminar':
        $id = $_GET['id'];

        $vec = $categorias->eliminar($id);
    break;
}

$datos = json_encode($vec);
echo $datos;
header('Content-Type: application/json');
?>