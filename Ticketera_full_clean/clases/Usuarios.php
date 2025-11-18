<?php
require_once(__DIR__ . '/Conexion.php');
class Usuarios {
    private $conexion;
    public function __construct() {
        $this->conexion = (new Conexion())->conexion;
    }
    // obtener usuario por usuario o correo
    public function getByUserOrEmail($valor) {
        $sql = 'SELECT * FROM usuarios WHERE usuario=? OR correo=? LIMIT 1';
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('ss', $valor, $valor);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->num_rows ? $res->fetch_assoc() : false;
    }
    // registrar usuario
    public function registrarUsuario($nombre, $usuario, $correo, $password, $fecha, $rol='cliente') {
        if (!$this->validarEdad($fecha)) return ['ok'=>false,'msg'=>'Debes ser mayor de edad'];
        // validar existencia
        $sql = 'SELECT id FROM usuarios WHERE usuario=? OR correo=? LIMIT 1';
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('ss',$usuario,$correo);
        $stmt->execute();
        $r = $stmt->get_result();
        if ($r->num_rows>0) return ['ok'=>false,'msg'=>'Usuario o correo ya registrado'];
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = 'INSERT INTO usuarios (nombre, usuario, correo, password, fecha_nacimiento, rol) VALUES (?,?,?,?,?,?)';
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param('ssssss',$nombre,$usuario,$correo,$hash,$fecha,$rol);
        if ($stmt->execute()) return ['ok'=>true,'msg'=>'Registrado'];
        return ['ok'=>false,'msg'=>'Error al registrar'];
    }
    // login por usuario o correo
    public function login($usuarioOcorreo, $password) {
        $user = $this->getByUserOrEmail($usuarioOcorreo);
        if (!$user) return false;
        if (password_verify($password, $user['password'])) return $user;
        return false;
    }
    public function validarEdad($fecha) {
        try {
            $birth = new DateTime($fecha);
        } catch(Exception $e) {
            return false;
        }
        $today = new DateTime();
        return $today->diff($birth)->y >= 18;
    }
    public function generarToken($usuario) {
        $user = $this->getByUserOrEmail($usuario);
        if (!$user) return false;
        $token = bin2hex(random_bytes(25));
        $stmt = $this->conexion->prepare('UPDATE usuarios SET token_reset=?, token_expire=DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id=?');
        $stmt->bind_param('si',$token,$user['id']);
        if ($stmt->execute()) return ['token'=>$token,'correo'=>$user['correo']];
        return false;
    }
    public function resetPassword($token,$newpass){
        $stmt = $this->conexion->prepare('SELECT id FROM usuarios WHERE token_reset=? AND token_expire > NOW() LIMIT 1');
        $stmt->bind_param('s',$token);
        $stmt->execute();
        $res=$stmt->get_result();
        if ($res->num_rows===0) return false;
        $row=$res->fetch_assoc();
        $hash = password_hash($newpass,PASSWORD_DEFAULT);
        $stmt = $this->conexion->prepare('UPDATE usuarios SET password=?, token_reset=NULL, token_expire=NULL WHERE id=?');
        $stmt->bind_param('si',$hash,$row['id']);
        return $stmt->execute();
    }
}
?>
