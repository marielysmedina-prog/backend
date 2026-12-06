<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json'); // <-- CORREGIDO: Colocado arriba junto a los otros headers

require_once('../modelos/conexion.php');
require_once('../modelos/proveedores.php');

$control = $_GET['control'] ?? ''; // <-- CORREGIDO: Evita errores si 'control' no viene en la URL
$proveedor = new proveedores($conexion);

$vec = []; // Inicializamos la variable para evitar respuestas indefinidas

switch($control){
    case 'consulta':
        $vec = $proveedor->consulta();
    break;
    case 'insertar':
        $json = file_get_contents('php://input');
        $params = json_decode($json);
        $vec = $proveedor->insertar($params);
    break;
    case 'editar':
        $json = file_get_contents('php://input');
        $id = $_GET['id'];
        $params = json_decode($json);
        $vec = $proveedor->editar($id, $params);
    break;
    case 'eliminar':
        $id = $_GET['id'];
        $vec = $proveedor->eliminar($id);
    break;
    default:
        $vec = ["ok" => false, "error" => "control no valido"];
    break;
}

echo json_encode($vec); // <-- CORREGIDO: Se imprime al final de todo el flujo
?>
