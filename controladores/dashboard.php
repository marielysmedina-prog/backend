<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');
require_once('../modelos/conexion.php');

// Fecha de hoy
$hoy = date('Y-m-d');

// 1. VENTAS DE HOY - real
$q = $conexion->query("SELECT IFNULL(SUM(total),0) as total, COUNT(*) as cantidad FROM ventas WHERE DATE(fecha)='$hoy'");
$r = $q->fetch_assoc();
$ventasHoy = floatval($r['total']);
$pedidosHoy = intval($r['cantidad']);

// 2. STOCK CRITICO - real
$q2 = $conexion->query("SELECT COUNT(*) as c FROM productos WHERE stock <= cantidad_minima");
$r2 = $q2->fetch_assoc();
$stockCritico = intval($r2['c']);

// 3. CATALOGO TOTAL - real
$q3 = $conexion->query("SELECT COUNT(*) as c FROM productos");
$r3 = $q3->fetch_assoc();
$catalogo = intval($r3['c']);

// 4. RENDIMIENTO SEMANAL - real, últimos 7 días
$semana = [];
for($i=6; $i>=0; $i--){
  $d = date('Y-m-d', strtotime("-$i days"));
  $q = $conexion->query("SELECT IFNULL(SUM(total),0) as t FROM ventas WHERE DATE(fecha)='$d'");
  $rr = $q->fetch_assoc();
  $semana[] = ['fecha'=>$d, 'dia'=>date('D', strtotime($d)), 'total'=>floatval($rr['t'])];
}

// 5. LO MAS VENDIDO por categoria_text - real
$masVendido = [];
$q4 = $conexion->query("SELECT categoria_text, COUNT(*) as c FROM productos GROUP BY categoria_text ORDER BY c DESC LIMIT 4");
$totalCat = 0;
$temp = [];
while($row = $q4->fetch_assoc()){ $temp[] = $row; $totalCat += intval($row['c']); }
foreach($temp as $t){
  $masVendido[] = ['categoria'=>($t['categoria_text'] ?: 'Sin categoria'), 'porcentaje'=> $totalCat>0 ? round(intval($t['c'])*100/$totalCat) : 0];
}

// 6. PEDIDOS RECIENTES - real, últimas 2 ventas
$pedidos = [];
$q5 = $conexion->query("SELECT * FROM ventas ORDER BY fecha DESC LIMIT 2");
while($row = $q5->fetch_assoc()){
  $pedidos[] = $row;
}

echo json_encode([
  'resultado'=>'ok',
  'ventasHoy'=>$ventasHoy,
  'pedidosHoy'=>$pedidosHoy,
  'stockCritico'=>$stockCritico,
  'catalogo'=>$catalogo,
  'semana'=>$semana,
  'masVendido'=>$masVendido,
  'pedidos'=>$pedidos
], JSON_UNESCAPED_UNICODE);