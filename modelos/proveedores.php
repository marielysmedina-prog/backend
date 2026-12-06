<?php
class proveedores{
    //Atributos
    private $conexion;
    public function __construct($conexion){
        $this->conexion = $conexion;
    } 
    
    //Métodos

    public function consulta(){
        $sql = "SELECT pr.* 
        FROM proveedores pr
        ORDER BY pr.razon_social;";

        $res = mysqli_query($this->conexion, $sql) or die("no encontro la tabla proveedor");

        $vec = [];

        while($row = mysqli_fetch_array($res)){
            $vec[] = $row;
        }

        return $vec;
    }

    public function eliminar($id){
        $sql = "DELETE FROM proveedores WHERE id_proveedor = $id"; 
        mysqli_query($this->conexion, $sql) or die("no se pudo eliminar el registro");

        $vec = [];
        $vec["resultado"] = "ok";
        $vec["mensaje"] = "Registro eliminado correctamente";

        return $vec;
    }

    public function insertar ($params){
        // Validamos que llegue la razón social para no guardar registros en blanco
        if (!$params || empty($params->razon_social)) {
            return ["resultado" => "error", "mensaje" => "Razón social vacía"];
        }

        $sql = "INSERT INTO proveedores(razon_social, direccion, telefono, email) 
        VALUES('$params->razon_social', '$params->direccion', '$params->telefono', '$params->email')";
        
        $res = mysqli_query($this->conexion, $sql);

        $vec = [];
        $vec["resultado"] = $res ? "ok" : "error";
        $vec["mensaje"] = $res ? "Insertado correctamente" : "Error al insertar";

        return $vec;
    }

    public function editar($id, $params){
        if (!$params || empty($params->razon_social)) {
            return ["resultado" => "error", "mensaje" => "Razón social vacía"];
        }

        $sql = "UPDATE proveedores SET razon_social = '$params->razon_social', direccion = '$params->direccion', telefono = '$params->telefono', email = '$params->email' 
        WHERE id_proveedor = $id";
        
        $res = mysqli_query($this->conexion, $sql);

        $vec = [];
        $vec["resultado"] = $res ? "ok" : "error";
        $vec["mensaje"] = $res ? "Editado correctamente" : "Error al editar";

        return $vec;
    }
}
?>