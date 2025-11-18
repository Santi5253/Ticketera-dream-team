<?php
require_once(__DIR__ . '/../clases/Usuarios.php');
$nombre = trim($_POST['nombre'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$fecha = $_POST['fecha'] ?? '';
$password = $_POST['password'] ?? '';
$rol = $_POST['rol'] ?? 'cliente';
if (!$nombre||!$usuario||!$correo||!$fecha||!$password) { header('Location: ../Registro.php?error=Completa todos los campos'); exit; }
$u = new Usuarios();
$res = $u->registrarUsuario($nombre,$usuario,$correo,$password,$fecha,$rol);
if ($res['ok']) header('Location: ../Login.php?m=1');
else header('Location: ../Registro.php?error='.urlencode($res['msg']));
exit;
?>
