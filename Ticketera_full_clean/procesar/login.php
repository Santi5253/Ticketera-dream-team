<?php
require_once(__DIR__ . '/../clases/Usuarios.php');

$usuarioOcorreo = trim($_POST['usuario'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$usuarioOcorreo || !$password) {
    header('Location: ../Login.php?error=Completa todos los campos');
    exit;
}

$u = new Usuarios();
$user = $u->login($usuarioOcorreo, $password);

if ($user) {
    session_start();
    session_regenerate_id(true); // evita secuestro de sesión
    $_SESSION['usuario'] = $user['usuario'];
    // Asegura que exista rol válido, si no existe considera 'cliente' por defecto
    $_SESSION['rol'] = $user['rol'] ?? 'cliente';

    if ($_SESSION['rol'] === 'cliente') {
        header('Location: ../cliente/home_cliente.php');
    } else {
        header('Location: ../empleado/home_empleado.php');
    }
    exit;
} else {
    header('Location: ../Login.php?error=Usuario o contraseña incorrectos');
    exit;
}
?>
