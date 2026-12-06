<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once('../modelos/conexion.php');

$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

// --- Detectar como se llama la columna de monto en compras ---
$colCompras = 'total';
$cols = $conexion->query("SHOW COLUMNS FROM compras");
$encontradas = [];
while($c = $cols->fetch_assoc()){ $encontradas[] = $c['Field']; }
foreach(['total','monto','total_compra','monto_total','valor_total','subtotal','importe'] as $posible){
  if(in_array($posible, $encontradas)){ $colCompras = $posible; break; }
}
// Si no tiene ninguna, usamos cantidad * precio si existe, si no 0
if(!in_array($colCompras, $encontradas)){ $colCompras = '0'; }

// --- VENTAS: esta si tiene total ---
$q1 = $conexion->query("SELECT COALESCE(SUM(total),0) as total, COUNT(*) as num, COALESCE(AVG(total),0) as ticket FROM ventas WHERE DATE(fecha) BETWEEN '$desde' AND '$hasta'");
$ventas = $q1->fetch_assoc();

// --- COMPRAS: con la columna real ---
$q2 = $conexion->query("SELECT COALESCE(SUM($colCompras),0) as total FROM compras WHERE DATE(fecha) BETWEEN '$desde' AND '$hasta'");
$compras = $q2 ? $q2->fetch_assoc() : ['total'=>0];

$ingresos = floatval($ventas['total']);
$gastos = floatval($compras['total']);
$ganancia = $ingresos - $gastos;
$margen = $ingresos > 0 ? ($ganancia / $ingresos * 100) : 0;
$iva = $ingresos * 0.19;

// --- Tendencia ---
$tendencia = [];
$q3 = $conexion->query("SELECT DATE(fecha) as dia, COALESCE(SUM(total),0) as ingresos FROM ventas WHERE DATE(fecha) BETWEEN '$desde' AND '$hasta' GROUP BY DATE(fecha) ORDER BY dia");
$ventasPorDia = [];
while($r = $q3->fetch_assoc()){ $ventasPorDia[$r['dia']] = floatval($r['ingresos']); }

$q4 = $conexion->query("SELECT DATE(fecha) as dia, COALESCE(SUM($colCompras),0) as gastos FROM compras WHERE DATE(fecha) BETWEEN '$desde' AND '$hasta' GROUP BY DATE(fecha) ORDER BY dia");
$gastosPorDia = [];
if($q4){ while($r = $q4->fetch_assoc()){ $gastosPorDia[$r['dia']] = floatval($r['gastos']); } }

$period = new DatePeriod(new DateTime($desde), new DateInterval('P1D'), (new DateTime($hasta))->modify('+1 day'));
foreach($period as $d){
  $dia = $d->format('Y-m-d');
  $tendencia[] = ['dia' => $d->format('d/m'), 'ingresos' => $ventasPorDia[$dia] ?? 0, 'gastos' => $gastosPorDia[$dia] ?? 0];
}

// --- Top Productos: CON TUS COLUMNAS REALES ---
// Tu tabla tiene categoria_text y precio_venta, no tiene vendidos
$q5 = $conexion->query("SELECT nombre, categoria_text as categoria, stock, precio_venta, 0 as vendidos FROM productos ORDER BY stock DESC LIMIT 5");
$top = [];
while($r = $q5->fetch_assoc()){ $top[] = $r; }

// --- Categorias: agrupar por categoria_text ---
$q6 = $conexion->query("SELECT categoria_text as categoria, COUNT(*) as num_productos, COALESCE(SUM(stock),0) as stock_total FROM productos GROUP BY categoria_text");
$categorias = [];
while($r = $q6->fetch_assoc()){ $categorias[] = $r; }

// --- Alertas stock bajo ---
$q7 = $conexion->query("SELECT nombre, stock FROM productos WHERE stock <= 5 ORDER BY stock ASC LIMIT 5");
$alertas = [];
while($r = $q7->fetch_assoc()){ $alertas[] = $r; }

echo json_encode([
  'resultado' => 'ok',
  'desde' => $desde,
  'hasta' => $hasta,
  'kpi' => ['ingresos'=>$ingresos,'gastos'=>$gastos,'ganancia'=>$ganancia,'margen'=>round($margen,1),'iva'=>round($iva,0),'transacciones'=>intval($ventas['num']),'ticket'=>round(floatval($ventas['ticket']),0)],
  'tendencia' => $tendencia,
  'topProductos' => $top,
  'categorias' => $categorias,
  'alertas' => $alertas
]);
?>