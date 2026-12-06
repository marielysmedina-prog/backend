<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { http_response_code(200); exit(); }

require_once('../modelos/conexion.php');
require_once('../modelos/pedidos.php');

// Captura la acción que manda Angular (?control=detalle, ?control=editar, etc.)
$control = $_GET['control'] ?? $_GET['op'] ?? 'consulta';
$pedido = new Pedidos($conexion);

switch($control){
    case 'consulta': 
        $vec = $pedido->consulta(); 
        break;
    case 'detalle': 
        // Aquí es donde atrapa el ID para buscar los productos de ese pedido en específico
        $vec = $pedido->detalle($_GET['id'] ?? 0); 
        break;
    case 'insertar':
        $raw = file_get_contents('php://input');
        $params = json_decode($raw);
        if(!$params) $params = (object)$_POST;
        $vec = $pedido->insertar($params); 
        break;
    case 'editar':
        $raw = file_get_contents('php://input');
        $params = json_decode($raw);
        if(!$params) $params = (object)$_POST;
        $vec = $pedido->editar($_GET['id'] ?? 0, $params); 
        break;
    case 'eliminar':
        $vec = $pedido->eliminar($_GET['id'] ?? 0); 
        break;
    default: 
        $vec = $pedido->consulta(); 
        break;
}

echo json_encode($vec);
?>