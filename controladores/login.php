<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once('../modelos/conexion.php');
require_once('../modelos/login.php');

$input = json_decode(file_get_contents("php://input"), true) ?: [];
$control = $_GET['control'] ?? $input['control'] ?? 'consulta';
$email = $input['email'] ?? $_GET['email'] ?? '';
$clave = $input['password'] ?? $input['clave'] ?? $_GET['clave'] ?? '';

$obj = new Login($conexion);

function normalizar($s){ 
  $s = strtolower(trim((string)$s));
  $s = strtr($s, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n']);
  return $s;
}

// --- 1. LOGIN ---
if ($control === 'consulta') {
  if (!$email || !$clave) { echo json_encode(["success"=>false,"message"=>"Falta email o clave"]); exit; }
  $res = $obj->consulta($email, $clave);
  if (isset($res[0]['validar']) && $res[0]['validar']==='valida') {
    echo json_encode(["success"=>true,"usuario"=>["id"=>$res[0]['id_usuario'],"nombre"=>$res[0]['nombre'],"email"=>$res[0]['email'],"rol"=>$res[0]['rol'] ?? 'Admin'],"token"=>"token-123"]);
  } else { echo json_encode(["success"=>false,"message"=>"Usuario o contraseña incorrectos"]); }
  exit;
}

// --- 2. REGISTRO ---
if ($control === 'registro') {
  $nombre = $input['nombre'] ?? '';
  if (!$email || !$clave || !$nombre) { echo json_encode(["success"=>false,"message"=>"Faltan datos"]); exit; }
  $ok = $obj->registrar($nombre, $email, $clave, $input['ciudad_nacimiento'] ?? '', $input['color_favorito'] ?? '', $input['cedula'] ?? '', $input['animal_favorito'] ?? '');
  echo json_encode($ok ? ["success"=>true,"message"=>"Usuario creado"] : ["success"=>false,"message"=>"Ese correo ya existe o no se pudo registrar"]);
  exit;
}

// --- 3. RECUPERAR PASO 1: verificar que el correo existe ---
if ($control === 'pedir_preguntas') {
  $u = $obj->buscarPorEmail($email);
  echo json_encode($u ? ["success"=>true] : ["success"=>false,"message"=>"Correo no encontrado"]);
  exit;
}

// --- 3. RECUPERAR PASO 2: verificar 3 de 4 ---
if ($control === 'verificar') {
  $u = $obj->buscarPorEmail($email);
  if (!$u) { echo json_encode(["success"=>false,"message"=>"Correo no encontrado"]); exit; }
  $aciertos = 0;
  if (normalizar($u['ciudad_nacimiento'] ?? '') === normalizar($input['ciudad_nacimiento'] ?? '') && ($input['ciudad_nacimiento'] ?? '')!=='') $aciertos++;
  if (normalizar($u['color_favorito'] ?? '') === normalizar($input['color_favorito'] ?? '') && ($input['color_favorito'] ?? '')!=='') $aciertos++;
  if (normalizar($u['cedula'] ?? '') === normalizar($input['cedula'] ?? '') && ($input['cedula'] ?? '')!=='') $aciertos++;
  if (normalizar($u['animal_favorito'] ?? '') === normalizar($input['animal_favorito'] ?? '') && ($input['animal_favorito'] ?? '')!=='') $aciertos++;
  if ($aciertos >= 3) echo json_encode(["success"=>true,"aciertos"=>$aciertos]);
  else echo json_encode(["success"=>false,"aciertos"=>$aciertos,"message"=>"Solo acertaste $aciertos de 4, necesitas 3"]);
  exit;
}

// --- 3. RECUPERAR PASO 3: cambiar clave ---
if ($control === 'cambiar_clave') {
  $nueva = $input['nuevaClave'] ?? '';
  if (!$email || !$nueva) { echo json_encode(["success"=>false,"message"=>"Faltan datos"]); exit; }
  $ok = $obj->cambiarClave($email, $nueva);
  echo json_encode($ok ? ["success"=>true] : ["success"=>false,"message"=>"No se pudo cambiar"]);
  exit;
}

echo json_encode(["success"=>false,"message"=>"Control no válido"]);
?>