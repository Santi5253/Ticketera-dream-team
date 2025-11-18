<?php
require_once(__DIR__ . '/clases/Usuarios.php');
$token = $_GET['token'] ?? '';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $new = $_POST['newpass'] ?? '';
    if ($token && $new) {
        $u = new Usuarios();
        if ($u->resetPassword($token,$new)) $mensaje='<p class="ok">Contraseña cambiada</p>';
        else $mensaje='<p class="error">Token inválido o expirado</p>';
    } else $mensaje='<p class="error">Datos faltantes</p>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><link rel="stylesheet" href="css/neon.css"><title>Reset</title></head>
<body>
<div class="login-container">
<h2>Restablecer contraseña</h2>
<?= $mensaje ?>
<form method="POST" action="reset_password.php">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <input type="password" name="newpass" placeholder="Nueva contraseña" required>
    <button type="submit">Cambiar</button>
</form>
<p><a href="Login.php">Volver</a></p>
</div>
</body></html>
