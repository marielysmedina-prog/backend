<?php
class clientes{
    private $conexion;
    public function __construct($conexion){ $this->conexion=$conexion; }
    public function consulta(){
        $sql="SELECT cl.*, ci.nombre as ciudad_nombre, d.nombre as departamento 
              FROM clientes cl
              LEFT JOIN ciudad ci ON cl.id_ciudad=ci.id_ciudad
              LEFT JOIN dpto d ON ci.id_dpto=d.id_dpto
              ORDER BY cl.nombre";
        $res=mysqli_query($this->conexion,$sql);
        $vec=[]; while($row=mysqli_fetch_assoc($res)) $vec[]=$row; return $vec;
    }
    public function eliminar($id){ $id=intval($id); mysqli_query($this->conexion,"DELETE FROM clientes WHERE id_cliente=$id"); return ["resultado"=>"ok"]; }
    public function insertar($params){ 
        $id_ciudad=intval($params->id_ciudad ?? 1);
        $sql="INSERT INTO clientes(identificacion,nombre,email,telefono,direccion,ciudad,id_ciudad) VALUES('".mysqli_real_escape_string($this->conexion,$params->identificacion)."','".mysqli_real_escape_string($this->conexion,$params->nombre)."','".mysqli_real_escape_string($this->conexion,$params->email)."','".mysqli_real_escape_string($this->conexion,$params->telefono)."','".mysqli_real_escape_string($this->conexion,$params->direccion)."','".mysqli_real_escape_string($this->conexion,$params->ciudad)."',$id_ciudad)";
        mysqli_query($this->conexion,$sql); return ["resultado"=>"ok","id"=>mysqli_insert_id($this->conexion)];
    }
    public function editar($id,$params){
        $id=intval($id);
        $sql="UPDATE clientes SET nombre='".mysqli_real_escape_string($this->conexion,$params->nombre)."' WHERE id_cliente=$id";
        mysqli_query($this->conexion,$sql); return ["resultado"=>"ok"];
    }
}
?>