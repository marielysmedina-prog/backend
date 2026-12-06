<?php
class Productos{
    private $conexion;
    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function consulta()
    {
        $sql = "SELECT p.* 
                FROM productos p
                ORDER BY p.id_productos DESC";

        $res = mysqli_query($this->conexion, $sql);
        if(!$res){
            return ["ok"=>false, "error"=>mysqli_error($this->conexion)];
        }
        $vec = [];
        while($row = mysqli_fetch_assoc($res)){
            $vec[] = $row;
        }
        return $vec;
    }

        public function eliminar($id){
        $id = intval($id);
        $sql = "DELETE FROM productos WHERE id_productos = $id"; 
        
        // Ejecutamos la consulta
        $resultado_query = mysqli_query($this->conexion, $sql);
        
        if(!$resultado_query){
            // Si la base de datos frena el borrado por una llave foránea, aquí capturamos el porqué
            return ["resultado" => "error", "mensaje" => "Error de base de datos: " . mysqli_error($this->conexion)];
        }

        // Verificamos si realmente se eliminó alguna fila
        if(mysqli_affected_rows($this->conexion) === 0){
            return ["resultado" => "error", "mensaje" => "No se encontró ningún producto con el ID: " . $id];
        }

        return ["resultado" => "ok", "mensaje" => "Registro eliminado correctamente"];
    }

    public function insertar ($params){
        $nombre = $this->conexion->real_escape_string($params->nombre ?? '');
        $codigo = $this->conexion->real_escape_string($params->codigo ?? $params->codigo_barras ?? 'P-'.time());
        
        $pc = floatval($params->precio_compra ?? $params->valor_compra ?? 0);
        $pv = floatval($params->precio_venta ?? $params->precio ?? 0);
        $stock = intval($params->cantidad_inicial ?? $params->stock ?? 0);
        $cant_min = intval($params->cantidad_minima ?? 10);
        
        $proveedor_text = $this->conexion->real_escape_string($params->proveedor ?? $params->proveedor_text ?? '');
        $categoria_text = $this->conexion->real_escape_string($params->categoria ?? $params->categoria_text ?? '');

        $id_categoria = intval($params->id_categoria ?? 1);
        $id_marca = intval($params->id_marca ?? 1);
        $id_proveedor = intval($params->id_proveedor ?? 1);

        $sql = "INSERT INTO productos(nombre, codigo, valor_compra, precio, stock, id_categoria, id_marca, id_proveedor, precio_compra, precio_venta, cantidad_inicial, cantidad_minima, proveedor_text, categoria_text) 
        VALUES('$nombre', '$codigo', $pc, $pv, $stock, $id_categoria, $id_marca, $id_proveedor, $pc, $pv, $stock, $cant_min, '$proveedor_text', '$categoria_text')";
        
        if(!mysqli_query($this->conexion, $sql)){
            return ["resultado"=>"error", "mensaje"=>mysqli_error($this->conexion), "sql"=>$sql];
        }

        return ["resultado"=>"ok", "mensaje"=>"Registro insertado correctamente"];
    }
    
    public function editar($id, $params){
        $id = intval($id);
        $nombre = $this->conexion->real_escape_string($params->nombre ?? '');
        $codigo = $this->conexion->real_escape_string($params->codigo ?? '');
        $pc = floatval($params->precio_compra ?? $params->valor_compra ?? 0);
        $pv = floatval($params->precio_venta ?? $params->precio ?? 0);
        $stock = intval($params->cantidad_inicial ?? $params->stock ?? 0);
        $cant_min = intval($params->cantidad_minima ?? 10);

        $proveedor_text = $this->conexion->real_escape_string($params->proveedor ?? $params->proveedor_text ?? '');
        $categoria_text = $this->conexion->real_escape_string($params->categoria ?? $params->categoria_text ?? '');

        $sql = "UPDATE productos SET 
                    nombre = '$nombre', 
                    codigo = '$codigo', 
                    valor_compra = $pc, 
                    precio = $pv, 
                    stock = $stock, 
                    precio_compra = $pc, 
                    precio_venta = $pv,
                    cantidad_inicial = $stock,
                    cantidad_minima = $cant_min,
                    proveedor_text = '$proveedor_text',
                    categoria_text = '$categoria_text'
                WHERE id_productos = $id";
        
        if(!mysqli_query($this->conexion, $sql)){
            return ["resultado"=>"error", "mensaje"=>mysqli_error($this->conexion)];
        }

        return ["resultado"=>"ok", "mensaje"=>"Registro editado correctamente"];
    }
}
