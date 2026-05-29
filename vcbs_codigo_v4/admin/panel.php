<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$totalCitas = $pdo->query("SELECT COUNT(*) FROM citas")->fetchColumn();
$totalServicios = $pdo->query("SELECT COUNT(*) FROM servicios")->fetchColumn();
$totalBarberos = $pdo->query("SELECT COUNT(*) FROM barberos")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor ancho">
        <section class="card">
            <h1>Panel de administración</h1>
            <p>Bienvenido, <?= htmlspecialchars($_SESSION["nombre"]) ?></p>

            <div class="grid">
                <div class="mini-card"><strong>Clientes</strong><span><?= $totalClientes ?></span></div>
                <div class="mini-card"><strong>Citas</strong><span><?= $totalCitas ?></span></div>
                <div class="mini-card"><strong>Servicios</strong><span><?= $totalServicios ?></span></div>
                <div class="mini-card"><strong>Barberos</strong><span><?= $totalBarberos ?></span></div>
            </div>

            <a class="btn" href="reservas.php">Ver reservas</a>
            <a class="btn secundario" href="servicios.php">CRUD servicios</a>
            <a class="btn secundario" href="barberos.php">Barberos</a>
            <a class="btn secundario" href="reportes.php">Reportes</a>
            <a class="btn peligro" href="../logout.php">Cerrar sesión</a>
        </section>
    </main>
</body>
</html>
