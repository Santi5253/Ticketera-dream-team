<?php
session_start();
// Comprueba la sesión y el rol de forma segura
if (!isset($_SESSION['usuario'], $_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    // Si hay algún rastro de sesión inválida, destruye para evitar loops
    session_unset();
    session_destroy();
    header('Location: ../Login.php?error=Acceso no autorizado');
    exit;
}
?>

<!DOCTYPE html><html lang='es'><head><meta charset='utf-8'><title>Dream Team - Cliente</title>
<link rel='stylesheet' href='../css/neon.css'></head><body>
<div class='login-container'>
<h1>Dream Team - Cliente</h1>
<p>Bienvenido <?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
<ul>
    <li><a href='comprar_boleta.php'>Comprar boleta</a></li>
    <li><a href='lista_invitados.php'>Registrarme en lista</a></li>
    <li><a href='reservar_mesa.php'>Reservar mesa VIP</a></li>
    <li><a href='mis_datos.php'>Mis datos / actualizar</a></li>
    <li><a href='../logout.php'>Cerrar sesión</a></li>
</ul>
</div></body></html>
