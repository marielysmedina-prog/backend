<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

$conn = new mysqli("localhost", "root", "", "ctrl_store_db");
if ($conn->connect_error) { echo json_encode(["resultado"=>"error","mensaje"=>"No conecta"]); exit(); }
$conn->set_charset("utf8");

$control = $_GET['control'] ?? '';
$data = json_decode(file_get_contents("php://input"), true) ?? [];

if ($control === 'consulta') {
    $sql = "SELECT c.id_compra, c.fecha, c.id_proveedor, c.id_productos, c.cantidad, c.iva, c.precio_compra, c.total_compra,
            prov.razon_social, prod.nombre, prod.codigo, NULL as imagen
            FROM compras c
            LEFT JOIN proveedores prov ON prov.id_proveedor = c.id_proveedor
            LEFT JOIN productos prod ON prod.id_productos = c.id_productos
            ORDER BY c.id_compra DESC";
    $res = $conn->query($sql);
    $lista = [];
    if ($res) { while($row = $res->fetch_assoc()){ $lista[] = $row; } }
    echo json_encode(["resultado"=>"ok","data"=>$lista]);
    exit();
}

if ($control === 'insertar') {
    $fecha = $data['fecha'] ?? date('Y-m-d');
    $id_proveedor = $data['id_proveedor'] ?? 0;
    $iva = $data['iva'] ?? 0;
    $productos = $data['productos'] ?? [];
    if (empty($productos) && isset($data['id_productos'])) {
        $productos = [['id_productos'=>$data['id_productos'],'cantidad'=>$data['cantidad']??1,'precio_compra'=>$data['precio_compra']??0]];
    }
    foreach ($productos as $p) {
        $id_prod = intval($p['id_productos'] ?? 0);
        $cant = intval($p['cantidad'] ?? 1);
        $precio = floatval($p['precio_compra'] ?? 0);
        $subtotal = $cant * $precio;
        $total = $subtotal + ($subtotal * ($iva / 100));
        $stmt = $conn->prepare("INSERT INTO compras (fecha, id_proveedor, id_productos, cantidad, iva, precio_compra, total_compra) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("siiiddd", $fecha, $id_proveedor, $id_prod, $cant, $iva, $precio, $total);
        $stmt->execute(); $stmt->close();

        // SUBIR STOCK EN PRODUCTOS
        $stmt2 = $conn->prepare("UPDATE productos SET stock = stock + ? WHERE id_productos = ?");
        $stmt2->bind_param("ii", $cant, $id_prod);
        $stmt2->execute(); $stmt2->close();
    }
    echo json_encode(["resultado"=>"ok"]); exit();
}

if ($control === 'editar') {
    $id = intval($_GET['id'] ?? 0);
    $fecha = $data['fecha'] ?? date('Y-m-d');
    $id_proveedor = $data['id_proveedor'] ?? 0;
    $iva = $data['iva'] ?? 0;
    $p = $data['productos'][0] ?? $data;
    $id_prod_nuevo = intval($p['id_productos'] ?? 0);
    $cant_nueva = intval($p['cantidad'] ?? 1);
    $precio = floatval($p['precio_compra'] ?? 0);
    $total = floatval($data['total_compra'] ?? ($cant_nueva * $precio));

    // Buscar la compra vieja para ajustar stock
    $vieja = $conn->query("SELECT id_productos, cantidad FROM compras WHERE id_compra = $id")->fetch_assoc();
    $id_prod_viejo = intval($vieja['id_productos'] ?? 0);
    $cant_vieja = intval($vieja['cantidad'] ?? 0);

    $stmt = $conn->prepare("UPDATE compras SET fecha=?, id_proveedor=?, id_productos=?, cantidad=?, iva=?, precio_compra=?, total_compra=? WHERE id_compra=?");
    $stmt->bind_param("siiidddi", $fecha, $id_proveedor, $id_prod_nuevo, $cant_nueva, $iva, $precio, $total, $id);
    $stmt->execute(); $stmt->close();

    // Quitar lo viejo y sumar lo nuevo
    if ($id_prod_viejo > 0) {
        $stmt2 = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_productos = ?");
        $stmt2->bind_param("ii", $cant_vieja, $id_prod_viejo);
        $stmt2->execute(); $stmt2->close();
    }
    if ($id_prod_nuevo > 0) {
        $stmt3 = $conn->prepare("UPDATE productos SET stock = stock + ? WHERE id_productos = ?");
        $stmt3->bind_param("ii", $cant_nueva, $id_prod_nuevo);
        $stmt3->execute(); $stmt3->close();
    }
    echo json_encode(["resultado"=>"ok"]); exit();
}

if ($control === 'eliminar') {
    $id = intval($_GET['id'] ?? 0);
    // Restar del stock lo que tenía esa compra
    $vieja = $conn->query("SELECT id_productos, cantidad FROM compras WHERE id_compra = $id")->fetch_assoc();
    if ($vieja) {
        $id_prod = intval($vieja['id_productos']);
        $cant = intval($vieja['cantidad']);
        $stmt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_productos = ?");
        $stmt->bind_param("ii", $cant, $id_prod);
        $stmt->execute(); $stmt->close();
    }
    $conn->query("DELETE FROM compras WHERE id_compra = $id");
    echo json_encode(["resultado"=>"ok"]); exit();
}