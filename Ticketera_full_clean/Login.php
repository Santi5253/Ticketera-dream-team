<?php
session_start();

// Si ya hay sesión válida y el rol es uno de los permitidos, redirigir.
// Pero sólo si el archivo destino existe — así evitamos redirecciones a páginas inexistentes.
if (isset($_SESSION['usuario'], $_SESSION['rol'])) {
    $rol = $_SESSION['rol'];
    if ($rol === 'cliente' && file_exists(__DIR__ . '/cliente/home_cliente.php')) {
        header('Location: cliente/home_cliente.php');
        exit;
    }
    if (in_array($rol, ['empleado','administrador','gerente']) && file_exists(__DIR__ . '/empleado/home_empleado.php')) {
        header('Location: empleado/home_empleado.php');
        exit;
    }
    // Si el rol no es válido, destruye la sesión por seguridad (evita loops)
    session_unset();
    session_destroy();
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login - Dream Team</title>
    <link rel="stylesheet" href="css/neon.css">
</head>
<body>
    <div class="login-container">
        <h1>Dream Team - Iniciar sesión</h1>
        <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form action="procesar/login.php" method="POST">
            <input type="text" name="usuario" placeholder="Usuario o correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>
        <p><a href="Registro.php">Crear cuenta</a> | <a href="recuperar_password.php">¿Olvidaste tu contraseña?</a></p>
    </div>
</body>
</html>
