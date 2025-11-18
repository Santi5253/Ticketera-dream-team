<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol']!=='cliente') { header('Location: ../Login.php'); exit; }
require_once(__DIR__ . '/../clases/Tickets.php');
require_once(__DIR__ . '/../clases/Usuarios.php');
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $evento = $_POST['evento']; $cantidad = intval($_POST['cantidad']);
    $u = new Usuarios();
    $user = $u->getByUserOrEmail($_SESSION['usuario']);
    $uid = $user['id'] ?? 0;
    $t = new Tickets();
    if ($t->comprarBoleta($uid, $evento, $cantidad, 50.00)) $msg='Compra registrada';
    else $msg='Error al registrar compra';
}
?>
<!DOCTYPE html><html lang='es'><head><meta charset='utf-8'><title>Comprar</title><link rel='stylesheet' href='../css/neon.css'></head><body>
<div class='login-container'>
<h2>Comprar boleta</h2>
<?php if($msg) echo '<div class="ok">'.htmlspecialchars($msg).'</div>'; ?>
<form method='POST'>
    <label>Evento</label>
    <input name='evento' required>
    <label>Cantidad</label>
    <input name='cantidad' type='number' value='1' min='1' required>
    <button type='submit'>Comprar</button>
</form>
<p><a href='home_cliente.php'>Volver</a></p>
</div></body></html>
