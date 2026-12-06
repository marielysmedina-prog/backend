<?php
class ventas{
    private $conexion;
    public function __construct($conexion){
        $this->conexion = $conexion;
        // ESTO EVITA QUE mysqli LANCE EXCEPCION HTML
        mysqli_report(MYSQLI_REPORT_OFF);
    } 
    
    public function consulta()
    {
        $sql = "SELECT v.*, 
        COALESCE(c.nombre, v.cliente, 'Cliente General') AS nombre_cliente, 
        u.nombre AS vendedor 
        FROM ventas v
        LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
        LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
        ORDER BY v.id_venta DESC";

        $res = mysqli_query($this->conexion, $sql);
        if(!$res){
            return ["resultado"=>"error","mensaje"=>mysqli_error($this->conexion)];
        }
        $vec = [];
        while($row = mysqli_fetch_assoc($res)){
            $vec[] = $row;
        }
        return $vec;
    }

    public function eliminar($id){
        $id = intval($id);
        $sql = "DELETE FROM ventas WHERE id_venta = $id"; 
        if(!mysqli_query($this->conexion, $sql)){
            return ["resultado"=>"error","mensaje"=>mysqli_error($this->conexion)];
        }
        return ["resultado" => "ok", "mensaje" => "Registro eliminado correctamente"];
    }

    public function insertar($params){
        try {
            $fecha = date('Y-m-d');
            
            $cliente = mysqli_real_escape_string($this->conexion, $params->cliente ?? 'Cliente General');
            $cedula = mysqli_real_escape_string($this->conexion, $params->cedula ?? '');
            $direccion = mysqli_real_escape_string($this->conexion, $params->direccion ?? '');
            $telefono = mysqli_real_escape_string($this->conexion, $params->telefono ?? '');
            $total = floatval($params->total ?? 0);

            $cantidad_total = intval($params->cantidad_total ?? 0);
            // ARREGLO: solo foreach si es arreglo de verdad
            if($cantidad_total == 0 && isset($params->productos) && is_array($params->productos)){
                foreach($params->productos as $p){ $cantidad_total += intval($p->cantidad ?? 1); }
            }
            if($cantidad_total == 0) $cantidad_total = 1;

            // Si detalle viene como arreglo, lo pasamos a texto
            $detalle_raw = $params->detalle ?? '';
            if(is_array($detalle_raw) || is_object($detalle_raw)){
                $detalle_raw = json_encode($detalle_raw);
            } else if($detalle_raw == '' && isset($params->productos)){
                $detalle_raw = is_array($params->productos) ? json_encode($params->productos) : strval($params->productos);
            }
            $detalle = mysqli_real_escape_string($this->conexion, $detalle_raw);
            $estado = mysqli_real_escape_string($this->conexion, $params->estado ?? 'Completada');

            $id_usuario = intval($params->id_usuario ?? 1);
            if($id_usuario == 0) $id_usuario = 1;
            $id_cliente = intval($params->id_cliente ?? 1);
            if($id_cliente == 0) $id_cliente = 1;
            $id_cliente_sql = $id_cliente;

            // Si productos es arreglo, sacamos el id del primer producto, si no, NULL
            $id_productos_sql = "NULL";
            if(isset($params->id_productos) && intval($params->id_productos) > 0){
                $id_productos_sql = intval($params->id_productos);
            } else if(isset($params->productos) && is_array($params->productos) && count($params->productos) > 0){
                $primero = $params->productos[0];
                $idp = intval($primero->id_productos ?? $primero->id ?? 0);
                if($idp > 0) $id_productos_sql = $idp;
            }

            $sql = "INSERT INTO ventas(fecha, id_cliente, cliente, cedula, direccion, telefono, id_productos, id_usuario, cantidad, cantidad_total, iva, total, detalle, estado) 
            VALUES('$fecha', $id_cliente_sql, '$cliente', '$cedula', '$direccion', '$telefono', $id_productos_sql, $id_usuario, $cantidad_total, $cantidad_total, 0, $total, '$detalle', '$estado')";
            
            if(!mysqli_query($this->conexion, $sql)){
                return ["resultado"=>"error","mensaje"=>"No insertó: ".mysqli_error($this->conexion), "sql"=>$sql];
            }

            // --- DESCONTAR STOCK DE CADA PRODUCTO ---
            if(isset($params->productos) && is_array($params->productos)){
                foreach($params->productos as $p){
                    $id_prod = intval($p->id_productos ?? $p->id ?? 0);
                    $cant_vendida = intval($p->cantidad ?? 1);
                    if($id_prod > 0 && $cant_vendida > 0){
                        // Resta la cantidad vendida al stock actual usando id_productos
                        $sqlUpdate = "UPDATE productos SET stock = stock - $cant_vendida WHERE id_productos = $id_prod";
                        mysqli_query($this->conexion, $sqlUpdate);
                    }
                }
            }

            return ["resultado" => "ok", "mensaje" => "Venta guardada y stock actualizado", "id" => mysqli_insert_id($this->conexion)];
        } catch (Throwable $e) {
            // NUNCA MANDAR HTML, SIEMPRE JSON
            return ["resultado"=>"error","mensaje"=>"Excepción: ".$e->getMessage()];
        }
    }

    public function editar($id, $params){
        $id = intval($id);
        $total = floatval($params->total ?? 0);
        $sql = "UPDATE ventas SET total = $total WHERE id_venta = $id";
        if(!mysqli_query($this->conexion, $sql)){
            return ["resultado"=>"error","mensaje"=>mysqli_error($this->conexion)];
        }
        return ["resultado" => "ok", "mensaje" => "Editado correctamente"];
    }
}
?>