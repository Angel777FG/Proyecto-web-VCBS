<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET["cancelar"]) && is_numeric($_GET["cancelar"])) {
    $stmt = $pdo->prepare("UPDATE citas SET estado = 'cancelada' WHERE id_cita = ?");
    $stmt->execute([(int) $_GET["cancelar"]]);
    header("Location: reservas.php");
    exit;
}

$citas = $pdo->query("
    SELECT c.id_cita, c.fecha, c.hora, c.estado,
           CONCAT(cl.nombre, ' ', cl.apellido) AS cliente,
           CONCAT(b.nombre, ' ', b.apellido) AS barbero,
           s.nombre AS servicio
    FROM citas c
    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN barberos b ON c.id_barbero = b.id_barbero
    INNER JOIN servicios s ON c.id_servicio = s.id_servicio
    ORDER BY c.fecha DESC, c.hora DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservas</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor ancho">
        <section class="card">
            <h1>Reservas del sistema</h1>

            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Barbero</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($citas as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c["cliente"]) ?></td>
                            <td><?= htmlspecialchars($c["barbero"]) ?></td>
                            <td><?= htmlspecialchars($c["servicio"]) ?></td>
                            <td><?= htmlspecialchars($c["fecha"]) ?></td>
                            <td><?= htmlspecialchars($c["hora"]) ?></td>
                            <td><?= htmlspecialchars($c["estado"]) ?></td>
                            <td>
                                <?php if ($c["estado"] !== "cancelada"): ?>
                                    <a href="reservas.php?cancelar=<?= $c["id_cita"] ?>" onclick="return confirm('¿Cancelar cita?')">Cancelar</a>
                                <?php else: ?>
                                    No disponible
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p><a href="panel.php">Volver</a></p>
        </section>
    </main>
</body>
</html>
