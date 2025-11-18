<?php
require_once(__DIR__.'/Conexion.php');
class Tickets {
    private $conexion;
    public function __construct(){ $this->conexion=(new Conexion())->conexion; }
    public function comprarBoleta($usuario_id, $evento, $cantidad, $precio_unit) {
        $total = $cantidad * $precio_unit;
        $sql = 'INSERT INTO ventas (usuario_id, evento, cantidad, total, creado_en) VALUES (?,?,?,?,NOW())';
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('isid',$usuario_id,$evento,$cantidad,$total);
        return $stmt->execute();
    }
}
?>
