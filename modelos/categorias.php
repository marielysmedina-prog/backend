<?php
class Categorias{
    //Atributos
    private $conexion;
    public function __construct($conexion){
        $this->conexion = $conexion;
    } 
    
    //Métodos

    public function consulta(){
        $sql = "SELECT * FROM categorias ORDER BY nombre_categoria";
        $res = mysqli_query($this->conexion, $sql);
        if (!$res) {
            return ["error" => true, "mensaje" => "No se pudo consultar la tabla categorias"];
        }

        $vec = [];
        while($row = mysqli_fetch_array($res, MYSQLI_ASSOC)){
            $vec[] = $row;
        }

        return $vec;
    }

    public function eliminar($id){
        // Corregido: id_categoria (en singular)
        $sql = "DELETE FROM categorias WHERE id_categoria = $id"; 
        $res = mysqli_query($this->conexion, $sql);
        
        if (!$res) {
            return ["error" => true, "mensaje" => "No se pudo eliminar el registro: " . mysqli_error($this->conexion)];
        }

        $vec = [];
        $vec["resultado"] = "ok";
        $vec["mensaje"] = "Registro eliminado correctamente";

        return $vec;
    }

    public function insertar($params){
        // Corregido: nombre_categoria y $params->nombre_categoria
        $sql = "INSERT INTO categorias(nombre_categoria) VALUES('$params->nombre_categoria')";
        $res = mysqli_query($this->conexion, $sql);

        if (!$res) {
            return ["error" => true, "mensaje" => "No insertó el registro: " . mysqli_error($this->conexion)];
        }

        $vec = [];
        $vec["resultado"] = "ok";
        $vec["mensaje"] = "Registro insertado correctamente";

        return $vec;
    }
    
    public function editar($id, $params){
        // Corregido: nombre_categoria, $params->nombre_categoria e id_categoria
        $sql = "UPDATE categorias SET nombre_categoria = '$params->nombre_categoria' WHERE id_categoria = $id";
        $res = mysqli_query($this->conexion, $sql);

        if (!$res) {
            return ["error" => true, "mensaje" => "No editó el registro: " . mysqli_error($this->conexion)];
        }

        $vec = [];
        $vec["resultado"] = "ok";
        $vec["mensaje"] = "Registro editado correctamente";

        return $vec;
    }
}
?>