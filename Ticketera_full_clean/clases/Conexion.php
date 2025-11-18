<?php
class Conexion {
    public $conexion;
    public function __construct() {
        $this->conexion = new mysqli('localhost','root','', 'ticketera_db');
        if ($this->conexion->connect_error) {
            die('Error MySQL: '.$this->conexion->connect_error);
        }
        $this->conexion->set_charset('utf8mb4');
    }
}
?>
