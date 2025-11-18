<?php
require_once(__DIR__ . '/clases/Usuarios.php');
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    if (!$usuario) $mensaje = '<p class="error">Usuario requerido</p>';
    else {
        $u = new Usuarios();
        $resp = $u->generarToken($usuario);
        if ($resp) {
            $token = $resp['token'];
            $link = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/reset_password.php?token=' . $token;
            $mensaje = "<div class='mensaje-exito'><p>Enlace generado:</p><a class='link-reset' href='$link'>Restablecer contraseña</a></div>";
        } else $mensaje = '<p class="error">Usuario no encontrado</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><link rel="stylesheet" href="css/neon.css"><title>Recuperar contraseña</title></head>
<body>
<div class="login-container">
<h2>Recuperar contraseña</h2>
<?= $mensaje ?>
<form method="POST" action="recuperar_password.php">
    <input type="text" name="usuario" placeholder="Usuario o correo" required>
    <button type="submit">Enviar enlace</button>
</form>
<p><a href="Login.php">Volver</a></p>
</div>
</body></html>
