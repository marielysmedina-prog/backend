<?php
class Ciudad{
    private $conexion;
    public function __construct($conexion){
        $this->conexion = $conexion;
    } 
    
    public function consulta(){
        // Trae todo con departamento para que sirva en los selects
        $sql = "SELECT c.id_ciudad, c.nombre, c.id_dpto, d.nombre as departamento 
                FROM ciudad c 
                LEFT JOIN dpto d ON d.id_dpto = c.id_dpto 
                ORDER BY d.nombre, c.nombre";
        $res = mysqli_query($this->conexion, $sql);
        if(!$res){
            // Si no existe tabla dpto, usa consulta simple
            $sql = "SELECT * FROM ciudad ORDER BY nombre";
            $res = mysqli_query($this->conexion, $sql);
        }

        $vec = [];
        while($row = mysqli_fetch_assoc($res)){
            $vec[] = $row;
        }
        return $vec;
    }

    public function consulta2($id_dpto){
        $id_dpto = intval($id_dpto);
        $sql = "SELECT * FROM ciudad WHERE id_dpto = $id_dpto ORDER BY nombre";
        $res = mysqli_query($this->conexion, $sql);
        
        $vec = [];
        if($res){
            while($row = mysqli_fetch_assoc($res)){
                $vec[] = $row;
            }
        }
        return $vec;
    }

    public function eliminar($id){
        $id = intval($id);
        mysqli_query($this->conexion, "DELETE FROM ciudad WHERE id_ciudad = $id");
        return ["resultado"=>"ok", "mensaje"=>"Registro eliminado correctamente"];
    }

    public function insertar($params){
        $nombre = mysqli_real_escape_string($this->conexion, trim($params->nombre ?? ''));
        $id_dpto = intval($params->dpto ?? $params->fo_dpto ?? $params->id_dpto ?? 0);
        
        if($nombre == '' || $id_dpto == 0){
            return ["resultado"=>"error", "mensaje"=>"Nombre y departamento son obligatorios"];
        }

        $sql = "INSERT INTO ciudad(nombre, id_dpto) VALUES('$nombre', $id_dpto)";
        $res = mysqli_query($this->conexion, $sql);
        
        if(!$res){
            return ["resultado"=>"error", "mensaje"=>mysqli_error($this->conexion), "sql"=>$sql];
        }

        return ["resultado"=>"ok", "mensaje"=>"Ciudad creada correctamente", "id"=>mysqli_insert_id($this->conexion)];
    }
    
    public function editar($id, $params){
        $id = intval($id);
        $nombre = mysqli_real_escape_string($this->conexion, trim($params->nombre ?? ''));
        $id_dpto = intval($params->dpto ?? $params->fo_dpto ?? $params->id_dpto ?? 0);

        if($nombre == ''){
            return ["resultado"=>"error", "mensaje"=>"Nombre obligatorio"];
        }

        $sql = "UPDATE ciudad SET nombre = '$nombre', id_dpto = $id_dpto WHERE id_ciudad = $id";
        mysqli_query($this->conexion, $sql);

        return ["resultado"=>"ok", "mensaje"=>"Ciudad actualizada correctamente"];
    }
}
?>