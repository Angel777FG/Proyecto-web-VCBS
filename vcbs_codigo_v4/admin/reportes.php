<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$reservasPorCliente = $pdo->query("
    SELECT CONCAT(cl.nombre, ' ', cl.apellido) AS cliente, COUNT(c.id_cita) AS total
    FROM clientes cl
    LEFT JOIN citas c ON cl.id_cliente = c.id_cliente
    GROUP BY cl.id_cliente
    ORDER BY total DESC
")->fetchAll(PDO::FETCH_ASSOC);

$serviciosMasSolicitados = $pdo->query("
    SELECT s.nombre AS servicio, COUNT(c.id_cita) AS total
    FROM servicios s
    LEFT JOIN citas c ON s.id_servicio = c.id_servicio
    GROUP BY s.id_servicio
    ORDER BY total DESC
")->fetchAll(PDO::FETCH_ASSOC);

$reservasPorFecha = $pdo->query("
    SELECT fecha, COUNT(*) AS total
    FROM citas
    GROUP BY fecha
    ORDER BY fecha DESC
")->fetchAll(PDO::FETCH_ASSOC);

$ocupacionBarbero = $pdo->query("
    SELECT CONCAT(b.nombre, ' ', b.apellido) AS barbero, COUNT(c.id_cita) AS total
    FROM barberos b
    LEFT JOIN citas c ON b.id_barbero = c.id_barbero
    GROUP BY b.id_barbero
    ORDER BY total DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor ancho">
        <section class="card">
            <h1>Reportes del sistema</h1>
            <p>Reportes básicos generados con consultas JOIN y agrupaciones.</p>

            <h2>Reservas por cliente</h2>
            <table>
                <tr><th>Cliente</th><th>Total reservas</th></tr>
                <?php foreach ($reservasPorCliente as $r): ?>
                    <tr><td><?= htmlspecialchars($r["cliente"]) ?></td><td><?= $r["total"] ?></td></tr>
                <?php endforeach; ?>
            </table>

            <h2>Servicios más solicitados</h2>
            <table>
                <tr><th>Servicio</th><th>Total reservas</th></tr>
                <?php foreach ($serviciosMasSolicitados as $r): ?>
                    <tr><td><?= htmlspecialchars($r["servicio"]) ?></td><td><?= $r["total"] ?></td></tr>
                <?php endforeach; ?>
            </table>

            <h2>Reservas por fecha</h2>
            <table>
                <tr><th>Fecha</th><th>Total reservas</th></tr>
                <?php foreach ($reservasPorFecha as $r): ?>
                    <tr><td><?= htmlspecialchars($r["fecha"]) ?></td><td><?= $r["total"] ?></td></tr>
                <?php endforeach; ?>
            </table>

            <h2>Ocupación por barbero</h2>
            <table>
                <tr><th>Barbero</th><th>Total citas</th></tr>
                <?php foreach ($ocupacionBarbero as $r): ?>
                    <tr><td><?= htmlspecialchars($r["barbero"]) ?></td><td><?= $r["total"] ?></td></tr>
                <?php endforeach; ?>
            </table>

            <p><a href="panel.php">Volver</a></p>
        </section>
    </main>
</body>
</html>
