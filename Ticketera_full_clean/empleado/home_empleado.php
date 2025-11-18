<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol']!=='empleado') { header('Location: ../Login.php'); exit; }
?>
<!DOCTYPE html><html lang='es'><head><meta charset='utf-8'><title>Dream Team - Empleado</title>
<link rel='stylesheet' href='../css/dashboard.css'></head><body>
<div class='sidebar'>
    <h2>Dream Team - Empleado</h2>
    <p><?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
    <nav>
        <a href='dashboard.php'>Dashboard</a>
        <a href='inventario.php'>Inventario</a>
        <a href='tomar_orden.php'>Tomar orden</a>
        <a href='registrar_venta.php'>Registrar venta</a>
        <a href='reportes.php'>Reportes</a>
        <a href='desempeno.php'>Evaluar desempeño</a>
        <a href='../logout.php'>Cerrar sesión</a>
    </nav>
</div>
<div class='content'>
    <h1>Panel</h1>
    <p>Bienvenido <?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
</div>
</body></html>
