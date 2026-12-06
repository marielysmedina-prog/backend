<?php
// Esta es la clase que habla con la tabla usuarios
class usuarios{
    // Atributo que guarda la conexión a la BD
    private $conexion;

    // Constructor: se ejecuta cuando hacemos new usuarios($conexion)
    public function __construct($conexion){
        $this->conexion = $conexion; // Guardamos la conexión para usarla después
    } 
    
    // MÉTODO 1: Trae todos los usuarios para listarlos en la tabla
    public function consulta(){
       // Armamos el SQL. u.* significa trae todas las columnas de usuarios
       $sql = "SELECT u.* FROM usuarios u ORDER BY u.nombre";
       // Ejecutamos el SQL en MySQL
       $res = mysqli_query($this->conexion, $sql);
       // Creamos un arreglo vacío para guardar los usuarios
       $vec = [];
       // Mientras haya filas, las metemos al arreglo. fetch_assoc = trae como nombre => valor
       while($row = mysqli_fetch_assoc($res)){
           $vec[] = $row; // Agregamos cada usuario al arreglo
       }
       // Devolvemos el arreglo con todos los usuarios
       return $vec;
    }

    // MÉTODO 2: Borrar un usuario por su id
    public function eliminar($id){
        $id = intval($id); // Convertimos el id a número para evitar hackeos
        $sql = "DELETE FROM usuarios WHERE id_usuario = $id"; // SQL para borrar
        mysqli_query($this->conexion, $sql); // Lo ejecutamos
        // Devolvemos un mensaje de ok
        return ["resultado"=>"ok","mensaje"=>"Registro eliminado correctamente"];
    }

    // MÉTODO 3: Insertar un usuario nuevo
    public function insertar($params){
        // $params viene del formulario de Angular. El ?? '' significa si no viene, pon vacío
        // mysqli_real_escape_string evita que metan comillas raras que dañen la BD
        $nombre = mysqli_real_escape_string($this->conexion, $params->nombre ?? '');
        $email = mysqli_real_escape_string($this->conexion, $params->email ?? '');
        $clave = mysqli_real_escape_string($this->conexion, $params->clave ?? '');
        $rol = mysqli_real_escape_string($this->conexion, $params->rol ?? 'vendedor'); // Si no elige rol, será vendedor
        $ident = mysqli_real_escape_string($this->conexion, $params->ident ?? '');
        $celular = mysqli_real_escape_string($this->conexion, $params->celular ?? '');

        // SQL para insertar en las columnas que SÍ existen en tu foto
        $sql = "INSERT INTO usuarios(nombre, email, clave, rol, ident, celular) 
                VALUES('$nombre', '$email', '$clave', '$rol', '$ident', '$celular')";
        mysqli_query($this->conexion, $sql); // Ejecutamos
        return ["resultado"=>"ok","mensaje"=>"Registro insertado correctamente"];
    }

    // MÉTODO 4: Editar un usuario que ya existe
    public function editar($id, $params){
        $id = intval($id); // Aseguramos que el id es número
        $nombre = mysqli_real_escape_string($this->conexion, $params->nombre ?? '');
        $email = mysqli_real_escape_string($this->conexion, $params->email ?? '');
        $clave = mysqli_real_escape_string($this->conexion, $params->clave ?? '');
        $rol = mysqli_real_escape_string($this->conexion, $params->rol ?? '');

        // SQL para actualizar solo ese id
        $sql = "UPDATE usuarios SET nombre='$nombre', email='$email', clave='$clave', rol='$rol' 
                WHERE id_usuario = $id";
        mysqli_query($this->conexion, $sql);
        return ["resultado"=>"ok","mensaje"=>"Registro editado correctamente"];
    }
}
?>