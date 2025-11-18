<?php
require_once(__DIR__.'/Conexion.php');
class Inventario {
    private $conexion;
    public function __construct(){ $this->conexion=(new Conexion())->conexion; }
    public function listar(){ 
        $res = $this->conexion->query('SELECT * FROM inventario ORDER BY id DESC');
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function agregar($nombre,$stock,$precio){
        $stmt=$this->conexion->prepare('INSERT INTO inventario (nombre,stock,precio) VALUES (?,?,?)');
        $stmt->bind_param('sid',$nombre,$stock,$precio);
        return $stmt->execute();
    }
}
?>
