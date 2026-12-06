<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') exit;

require_once '../modelos/conexion.php';
require_once '../modelos/pedidos.php';

$obj = new Pedidos($conexion);

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $datos = $obj->consulta();
    echo json_encode($datos);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $d = json_decode(file_get_contents("php://input"));
    $res = $obj->insertar($d);
    echo json_encode($res);
}
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_GET['id'] ?? 0;
    echo json_encode($obj->eliminar($id));
}
?>