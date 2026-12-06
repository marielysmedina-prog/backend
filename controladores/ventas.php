<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once('../modelos/conexion.php');

require_once('../modelos/conexion.php');
require_once('../modelos/ventas.php');

$control = $_GET['control'] ?? '';
$venta = new ventas($conexion);

switch($control){
    case 'consulta':
        $datos = $venta->consulta();
        $vec = ["data" => $datos];
    break;
    case 'insertar':
        $json = file_get_contents('php://input');
        $params = json_decode($json);
        if(!$params){
            $vec = ["resultado"=>"error","mensaje"=>"No llegó JSON"];
        } else {
            $vec = $venta->insertar($params);
        }
    break;
    case 'editar':
        $json = file_get_contents('php://input');
        $id = $_GET['id'] ?? 0;
        $params = json_decode($json);
        $vec = $venta->editar($id, $params);
    break;
    case 'eliminar':
        $id = $_GET['id'] ?? 0;
        $vec = $venta->eliminar($id);
    break;
    default:
        $vec = ["error" => "control no definido"];
    break;
}

echo json_encode($vec);
?>