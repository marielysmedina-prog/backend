<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json'); // <-- Se mueve arriba, antes de cualquier salida

require_once('../modelos/conexion.php');
require_once('../modelos/compras.php');

$control = $_GET['control'] ?? '';
$compra = new compras($conexion);
$vec = [];

switch($control){
    case 'consulta':
        $vec = $compra->consulta();
    break;
    case 'insertar':
        $json = file_get_contents('php://input');
        $params = json_decode($json);
        $vec = $compra->insertar($params);
    break;
    case 'editar':
        $json = file_get_contents('php://input');
        $id = $_GET['id'] ?? null;
        $params = json_decode($json);
        $vec = $compra->editar($id, $params);
    break;
    case 'eliminar':
        $id = $_GET['id'] ?? null;
        $vec = $compra->eliminar($id);
    break;
}

echo json_encode($vec);
?>