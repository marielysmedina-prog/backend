<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Content-Type: application/json; charset=utf-8');

require_once('../modelos/conexion.php');
require_once('../modelos/productos.php');

$control = $_GET['control'] ?? '';
$producto = new Productos($conexion);

// --- FUNCION DE VALIDACION QUE SE USA EN INSERTAR Y EDITAR ---
function validarProducto($params, $conexion, $idEditar = 0){
    $nombre = trim($params->nombre ?? '');
    $codigo = trim($params->codigo ?? '');
    $precio_venta = floatval($params->precio_venta ?? $params->precio ?? 0);
    $precio_compra = floatval($params->precio_compra ?? 0);
    $stock = $params->stock ?? 0;
    $categoria = trim($params->categoria_text ?? $params->categoria ?? '');

    // 1. Nombre
    if($nombre === '' || strlen($nombre) < 3){
        return "El nombre es obligatorio y debe tener minimo 3 letras";
    }
    // Que no sea pura basura tipo "wwww" o "mm"
    if(preg_match('/^(.)\\1{3,}$/', $nombre)){
        return "El nombre no puede ser solo letras repetidas";
    }

    // 2. Codigo
    if($codigo === '' || strlen($codigo) < 2){
        return "El codigo es obligatorio y debe tener minimo 2 caracteres";
    }

    // 3. Precio venta - ESTO ES LO QUE TE FALTABA
    if($precio_venta <= 0){
        return "El precio de venta debe ser mayor a 0";
    }

    // 4. Precio compra
    if($precio_compra < 0){
        return "El precio de compra no puede ser negativo";
    }
    if($precio_compra > 0 && $precio_venta < $precio_compra){
        return "El precio de venta no puede ser menor al precio de compra, pierdes plata";
    }

    // 5. Stock - ESTO ES LO QUE TE DEJO ENTRAR EL -10
    if(!is_numeric($stock) || intval($stock) != $stock && !is_int($stock)){
        // Si viene como "10.5" o texto, lo rechazamos
        if(!preg_match('/^-?\d+$/', strval($stock))){
            return "El stock debe ser un numero entero";
        }
    }
    if(intval($stock) < 0){
        return "El stock no puede ser negativo";
    }

    // 6. Categoria
    if($categoria === ''){
        return "Debes elegir una categoria";
    }

    // 7. Codigo repetido - en insertar busca cualquiera, en editar busca otro que no sea el mismo
    $codigoSeguro = $conexion->real_escape_string($codigo);
    $sql = "SELECT id_productos FROM productos WHERE codigo='$codigoSeguro'";
    if($idEditar > 0){
        $sql .= " AND id_productos != $idEditar";
    }
    $q = $conexion->query($sql);
    if($q && $q->num_rows > 0){
        return "Ese codigo ya existe, usa otro";
    }

    return ""; // Todo bien
}

switch($control){
    case 'consulta':
        $vec = $producto->consulta();
    break;

    case 'insertar':
        $json = file_get_contents('php://input');
        $params = json_decode($json);

        $error = validarProducto($params, $conexion, 0);
        if($error !== ""){
            echo json_encode(["resultado" => "error", "mensaje" => $error]);
            exit;
        }

        $vec = $producto->insertar($params);
    break;

    case 'editar':
        $json = file_get_contents('php://input');
        $id = intval($_GET['id'] ?? 0);
        $params = json_decode($json);

        if($id <= 0){
            echo json_encode(["resultado" => "error", "mensaje" => "ID de producto no valido"]);
            exit;
        }

        $error = validarProducto($params, $conexion, $id);
        if($error !== ""){
            echo json_encode(["resultado" => "error", "mensaje" => $error]);
            exit;
        }

        $vec = $producto->editar($id, $params);
    break;

    case 'eliminar':
        $id = intval($_GET['id'] ?? 0);
        if($id <= 0){
            echo json_encode(["resultado" => "error", "mensaje" => "ID no valido"]);
            exit;
        }
        $vec = $producto->eliminar($id);
    break;

    default:
        $vec = ["ok"=>false, "error"=>"control no valido"];
}

echo json_encode($vec);