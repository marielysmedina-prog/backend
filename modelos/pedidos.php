<?php
class Pedidos{
    private $conexion;
    public function __construct($conexion){ $this->conexion = $conexion; 
    } 
    
    public function consulta()
    {
        $sql = "SELECT pe.id_pedido, pe.fecha_pedido, pe.monto_total, pe.iva, pe.estado,
                       cl.id_cliente, cl.nombre as cliente, cl.telefono, cl.email, 
                       cl.direccion, cl.ciudad, cl.barrio, cl.codigoPostal, 
                       cl.documento, cl.identificacion,
                       u.nombre as vendedor
                FROM pedidos pe
                LEFT JOIN clientes cl ON pe.id_cliente = cl.id_cliente
                LEFT JOIN usuarios u ON pe.id_usuario = u.id_usuario
                ORDER BY pe.id_pedido DESC";
        $res = mysqli_query($this->conexion, $sql);
        $vec = [];
        if(!$res) return []; // <- si falla no devuelvo error que rompe el front
        while($row = mysqli_fetch_assoc($res)){
            // Saco los articulos con otra consulta rapida
            $idp = intval($row["id_pedido"]);
            $r2 = mysqli_query($this->conexion, "SELECT COALESCE(SUM(cantidad),1) as art, COALESCE(SUM(subtotal),0) as subt FROM detalle_pedido WHERE id_pedido=$idp");
            $d2 = $r2 ? mysqli_fetch_assoc($r2) : ["art"=>1,"subt"=>0];
            
            $ciudad_txt = $row["ciudad"] ?? "Bogotá";
            $depto_txt = "Cundinamarca";
            if(strpos($ciudad_txt, '-') !== false){
                $partes = explode('-', $ciudad_txt, 2);
                $ciudad_txt = trim($partes[0]);
                $depto_txt = trim($partes[1]);
            }
            $subtotal = floatval($d2["subt"] ?: $row["monto_total"]);
            $total = floatval($row["monto_total"]);
            $costoEnvio = 12000;
            if($total < $subtotal) $total = $subtotal + $costoEnvio;

            $vec[] = [
                "id" => $row["id_pedido"],
                "id_cliente" => $row["id_cliente"] ?? 0,
                "cliente" => $row["cliente"] ?? "Cliente Generico",
                "telefono" => $row["telefono"] ?? "",
                "email" => $row["email"] ?? "",
                "direccion" => $row["direccion"] ?? "",
                "barrio" => $row["barrio"] ?? "",
                "codigoPostal" => $row["codigoPostal"] ?? "",
                "ciudad" => $ciudad_txt,
                "departamento" => $depto_txt,
                "documento" => $row["documento"] ?? $row["identificacion"] ?? "CC",
                "identificacion" => $row["identificacion"] ?? "",
                "descripcion" => "Pedido minimarket",
                "articulos" => intval($d2["art"]),
                "subtotal" => $subtotal,
                "costoEnvio" => $costoEnvio,
                "total" => $total,
                "monto_total" => $total,
                "tipo" => "En línea",
                "vendedor" => $row["vendedor"] ?? "Admin",
                "estado" => $row["estado"] ?? "Nuevo"
            ];
        }
        return $vec;
    }

    public function detalle($id){
        $id = intval($id);
        $sql = "SELECT dp.cantidad, dp.precio_unitario, dp.subtotal, dp.id_producto,
                       p.nombre, p.codigo, p.id_productos, p.stock
                FROM detalle_pedido dp
                LEFT JOIN productos p ON p.id_productos = dp.id_producto
                WHERE dp.id_pedido = $id";
        $res = mysqli_query($this->conexion, $sql);
        $vec=[];
        if($res){
            while($r=mysqli_fetch_assoc($res)){
                $vec[] = [
                    "id" => $r["id_producto"],
                    "id_producto" => $r["id_producto"],
                    "codigo" => $r["codigo"] ?? $r["id_producto"],
                    "nombre" => $r["nombre"] ?? "Producto ".$r["id_producto"],
                    "precio" => floatval($r["precio_unitario"]),
                    "precio_unitario" => floatval($r["precio_unitario"]),
                    "cantidad" => intval($r["cantidad"]),
                    "subtotal" => floatval($r["subtotal"])
                ];
            }
        }
        return $vec;
    }

    public function eliminar($id){
        $id = intval($id);
        $res = mysqli_query($this->conexion, "SELECT id_producto, cantidad FROM detalle_pedido WHERE id_pedido=$id");
        if($res){
            while($row=mysqli_fetch_assoc($res)){
                $idp=intval($row['id_producto']); $cant=intval($row['cantidad']);
                mysqli_query($this->conexion, "UPDATE productos SET stock = stock + $cant WHERE id_productos=$idp");
            }
        }
        mysqli_query($this->conexion, "DELETE FROM detalle_pedido WHERE id_pedido = $id");
        mysqli_query($this->conexion, "DELETE FROM pedidos WHERE id_pedido = $id");
        return ["resultado"=>"ok"];
    }

    public function insertar($params){
        $nombre = trim($params->cliente ?? 'Cliente Nuevo');
        $telefono = trim($params->telefono ?? '3000000000');
        $email = trim($params->email ?? 'cliente'.time().'@test.com');
        $direccion = trim($params->direccion ?? 'Sin direccion');
        $ciudad = trim($params->ciudad ?? 'Bogotá');
        $barrio = trim($params->barrio ?? '');
        $codigoPostal = trim($params->codigoPostal ?? '');
        $documento = trim($params->documento ?? 'CC');
        $identificacion = trim($params->identificacion ?? $telefono);
        $departamento = trim($params->departamento ?? 'Cundinamarca');
        $estado = trim($params->estado ?? 'Nuevo');
        if($identificacion=='') $identificacion=$telefono;

        $nombre_esc = mysqli_real_escape_string($this->conexion, $nombre);
        $telefono_esc = mysqli_real_escape_string($this->conexion, $telefono);
        $email_esc = mysqli_real_escape_string($this->conexion, $email);
        $direccion_esc = mysqli_real_escape_string($this->conexion, $direccion);
        $ciudad_completa = $ciudad . ' - ' . $departamento;
        $ciudad_esc = mysqli_real_escape_string($this->conexion, $ciudad_completa);
        $barrio_esc = mysqli_real_escape_string($this->conexion, $barrio);
        $codigoPostal_esc = mysqli_real_escape_string($this->conexion, $codigoPostal);
        $doc_esc = mysqli_real_escape_string($this->conexion, $documento);
        $ident_esc = mysqli_real_escape_string($this->conexion, $identificacion);
        $estado_esc = mysqli_real_escape_string($this->conexion, $estado);

        $id_cliente=0;
        $r = mysqli_query($this->conexion, "SELECT id_cliente FROM clientes WHERE identificacion='$ident_esc' LIMIT 1");
        if($r && mysqli_num_rows($r)>0) $id_cliente=intval(mysqli_fetch_assoc($r)['id_cliente']);
        else{
            $r = mysqli_query($this->conexion, "SELECT id_cliente FROM clientes WHERE telefono='$telefono_esc' LIMIT 1");
            if($r && mysqli_num_rows($r)>0) $id_cliente=intval(mysqli_fetch_assoc($r)['id_cliente']);
        }

        if($id_cliente>0){
            mysqli_query($this->conexion, "UPDATE clientes SET documento='$doc_esc', nombre='$nombre_esc', email='$email_esc', telefono='$telefono_esc', direccion='$direccion_esc', ciudad='$ciudad_esc', barrio='$barrio_esc', codigoPostal='$codigoPostal_esc' WHERE id_cliente=$id_cliente");
        } else {
            $id_ciudad=1;
            $rc = mysqli_query($this->conexion, "SELECT id_ciudad FROM ciudad ORDER BY id_ciudad LIMIT 1");
            if($rc && mysqli_num_rows($rc)>0) $id_ciudad=intval(mysqli_fetch_assoc($rc)['id_ciudad']);
            mysqli_query($this->conexion, "INSERT INTO clientes(documento, identificacion, nombre, email, telefono, direccion, ciudad, id_ciudad, barrio, codigoPostal) VALUES('$doc_esc','$ident_esc','$nombre_esc','$email_esc','$telefono_esc','$direccion_esc','$ciudad_esc',$id_ciudad,'$barrio_esc','$codigoPostal_esc')");
            $id_cliente=mysqli_insert_id($this->conexion);
        }
        if($id_cliente==0) $id_cliente=1;

        $total = floatval($params->total ?? $params->monto_total ?? $params->subtotal ?? 0);
        if(isset($params->productos) && is_array($params->productos)){
            $total_calc = 0; foreach($params->productos as $p){ $total_calc+=floatval($p->precio ?? $p->precio_unitario ?? 0)*intval($p->cantidad ?? 1); }
            if($total_calc>0) $total = $total_calc + floatval($params->costoEnvio ?? 12000);
        }
        if($total<=0) $total=15000;

        $fecha=date('Y-m-d H:i:s'); $iva=$total*0.19;
        mysqli_query($this->conexion, "INSERT INTO pedidos(id_cliente, fecha_pedido, monto_total, iva, estado, id_usuario) VALUES($id_cliente,'$fecha',$total,$iva,'$estado_esc',1)");
        $id_pedido=mysqli_insert_id($this->conexion);

        if(isset($params->productos) && is_array($params->productos)){
            foreach($params->productos as $p){
                $id_prod=intval($p->id ?? $p->id_producto ?? 0);
                if($id_prod==0) continue;
                $cant=intval($p->cantidad ?? 1); $precio=floatval($p->precio ?? $p->precio_unitario ?? 0);
                $sub=$cant*$precio;
                mysqli_query($this->conexion, "INSERT INTO detalle_pedido(id_pedido, id_producto, cantidad, precio_unitario, subtotal) VALUES($id_pedido,$id_prod,$cant,$precio,$sub)");
                mysqli_query($this->conexion, "UPDATE productos SET stock = stock - $cant WHERE id_productos=$id_prod");
            }
        }
        return ["resultado"=>"ok","id_pedido"=>$id_pedido];
    }

    public function editar($id, $params){
        $id=intval($id);
        $total=floatval($params->total ?? $params->monto_total ?? $params->subtotal ?? 0);
        $estado = trim($params->estado ?? '');
        $sets_pedido = [];
        if($total>0) $sets_pedido[]="monto_total=$total";
        if($estado!='') $sets_pedido[]="estado='".mysqli_real_escape_string($this->conexion,$estado)."'";
        if($sets_pedido) mysqli_query($this->conexion, "UPDATE pedidos SET ".implode(',', $sets_pedido)." WHERE id_pedido=$id");

        $id_cli=intval($params->id_cliente ?? 0);
        if($id_cli==0){ $r=mysqli_query($this->conexion,"SELECT id_cliente FROM pedidos WHERE id_pedido=$id LIMIT 1"); if($r&&mysqli_num_rows($r)>0) $id_cli=intval(mysqli_fetch_assoc($r)['id_cliente']); }
        if($id_cli>0){
            $sets=[];
            if(isset($params->cliente)) $sets[]="nombre='".mysqli_real_escape_string($this->conexion,$params->cliente)."'";
            if(isset($params->telefono)) $sets[]="telefono='".mysqli_real_escape_string($this->conexion,$params->telefono)."'";
            if(isset($params->email)) $sets[]="email='".mysqli_real_escape_string($this->conexion,$params->email)."'";
            if(isset($params->direccion)) $sets[]="direccion='".mysqli_real_escape_string($this->conexion,$params->direccion)."'";
            if(isset($params->barrio)) $sets[]="barrio='".mysqli_real_escape_string($this->conexion,$params->barrio)."'";
            if(isset($params->codigoPostal)) $sets[]="codigoPostal='".mysqli_real_escape_string($this->conexion,$params->codigoPostal)."'";
            $ciudad=trim($params->ciudad ?? ''); $depto=trim($params->departamento ?? '');
            if($ciudad!=''){ $sets[]="ciudad='".mysqli_real_escape_string($this->conexion,$ciudad.' - '.$depto)."'"; }
            if($sets) mysqli_query($this->conexion,"UPDATE clientes SET ".implode(',',$sets)." WHERE id_cliente=$id_cli");
        }

        if(isset($params->productos) && is_array($params->productos)){
            $r=mysqli_query($this->conexion,"SELECT id_producto, cantidad FROM detalle_pedido WHERE id_pedido=$id");
            if($r){ while($row=mysqli_fetch_assoc($r)){ mysqli_query($this->conexion,"UPDATE productos SET stock=stock+ ".intval($row['cantidad'])." WHERE id_productos=".intval($row['id_producto'])); } }
            mysqli_query($this->conexion,"DELETE FROM detalle_pedido WHERE id_pedido=$id");
            foreach($params->productos as $p){
                $id_prod=intval($p->id ?? $p->id_producto ?? 0); if($id_prod==0) continue;
                $cant=intval($p->cantidad ?? 1); $precio=floatval($p->precio ?? $p->precio_unitario ?? 0);
                mysqli_query($this->conexion,"INSERT INTO detalle_pedido(id_pedido, id_producto, cantidad, precio_unitario, subtotal) VALUES($id,$id_prod,$cant,$precio,".($cant*$precio).")");
                mysqli_query($this->conexion,"UPDATE productos SET stock=stock-$cant WHERE id_productos=$id_prod");
            }
        }
        return ["resultado"=>"ok"];
    }

    public function estadisticas(){
        $sql1 = "SELECT COUNT(*) as total_pedidos, SUM(monto_total) as dinero_total FROM pedidos";
        $r1 = mysqli_query($this->conexion, $sql1);
        $d1 = $r1 ? mysqli_fetch_assoc($r1) : ["total_pedidos"=>0,"dinero_total"=>0];
        $sql2 = "SELECT p.nombre, p.codigo, SUM(dp.cantidad) as vendidos, p.stock 
                 FROM detalle_pedido dp 
                 LEFT JOIN productos p ON p.id_productos = dp.id_producto 
                 GROUP BY dp.id_producto 
                 ORDER BY vendidos DESC LIMIT 10";
        $r2 = mysqli_query($this->conexion, $sql2);
        $top = [];
        if($r2){ while($row = mysqli_fetch_assoc($r2)){ $top[] = $row; } }
        return [
            "total_pedidos" => intval($d1["total_pedidos"] ?? 0),
            "dinero_total" => floatval($d1["dinero_total"] ?? 0),
            "productos_mas_vendidos" => $top
        ];
    }
}
?>