<?php
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registro - Dream Team</title>
    <link rel="stylesheet" href="css/neon.css">
</head>
<body>
    <div class="register-container">
        <h1>Crear cuenta</h1>
        <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form action="procesar/registrar_usuario.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="date" name="fecha" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <select name="rol" required>
                <option value="cliente">Cliente</option>
                <option value="empleado">Empleado</option>
                <option value="administrador">Administrador</option>
                <option value="gerente">Gerente</option>
            </select>
            <button type="submit">Registrarse</button>
        </form>
        <p><a href="Login.php">Volver al login</a></p>
    </div>
</body>
</html>
