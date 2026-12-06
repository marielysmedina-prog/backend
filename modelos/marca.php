<?php
class marca{
    //Atributos
    private $conexion;
    public function __construct($conexion){
        $this->conexion = $conexion;
    } 
    
    //Métodos

    public function consulta(){
       $sql = "SELECT m.* 
       FROM marca m
       ORDER BY m.nombre";

       $res = mysqli_query($this->conexion, $sql) or die("no encontro la tabla marca");

       $vec = [];

       while($row = mysqli_fetch_array($res)){
           $vec[] = $row;
       }

       return $vec;
    }

    public function eliminar($id){
        $sql = "DELETE FROM marca WHERE id_marca = $id"; 
        mysqli_query($this->conexion, $sql) or die("no se pudo eliminar el registro");

        $vec = [];
        $vec["resultado"] = "ok";
        $vec["mensaje"] = "Registro eliminado correctamente";

        return $vec;
    }

    public function insertar($params){
        $sql = "INSERT INTO marca(nombre) VALUES('$params->nombre')";
        mysqli_query($this->conexion, $sql) or die("no insertó el registro");

        $vec = [];
        $vec["resultado"] = "ok";
        $vec["mensaje"] = "no insertó el registro";

        return $vec;
    }

    public function editar($id, $params){
        $sql = "UPDATE marca SET nombre = '$params->nombre' WHERE id_marca = $id";
        mysqli_query($this->conexion, $sql) or die("no edito el registro");

        $vec = [];
        $vec["resultado"] = "ok";
        $vec["mensaje"] = "no edito el registro";

        return $vec;
    }
}
?>