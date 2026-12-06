<?php
class Login {
  private $conexion;
  public function __construct($conexion){ $this->conexion = $conexion; }

  public function consulta($email, $clave){
    $sql = "SELECT * FROM usuarios WHERE email = ? AND clave = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("ss", $email, $clave);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    if(count($res)>0){ $res[0]['validar']='valida'; }
    return $res;
  }

  public function registrar($nombre,$email,$clave,$ciudad,$color,$cedula,$animal){
    // Si ya existe, no lo crea
    $chk = $this->conexion->prepare("SELECT id_usuario FROM usuarios WHERE email=?");
    $chk->bind_param("s",$email); $chk->execute(); $chk->store_result();
    if($chk->num_rows>0) return false;
    $rol='empleado';
    $stmt = $this->conexion->prepare("INSERT INTO usuarios (nombre,email,clave,rol,ciudad_nacimiento,color_favorito,cedula,animal_favorito) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss",$nombre,$email,$clave,$rol,$ciudad,$color,$cedula,$animal);
    return $stmt->execute();
  }

  public function buscarPorEmail($email){
    $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->bind_param("s",$email); $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
  }

  public function cambiarClave($email,$nueva){
    $stmt = $this->conexion->prepare("UPDATE usuarios SET clave=? WHERE email=?");
    $stmt->bind_param("ss",$nueva,$email);
    return $stmt->execute();
  }
}
?>