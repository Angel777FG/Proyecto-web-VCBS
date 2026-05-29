<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: ../login.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.id_cita, c.fecha, c.hora, c.estado,
           s.nombre AS servicio,
           CONCAT(b.nombre, ' ', b.apellido) AS barbero
    FROM citas c
    INNER JOIN servicios s ON c.id_servicio = s.id_servicio
    INNER JOIN barberos b ON c.id_barbero = b.id_barbero
    WHERE c.id_cliente = ?
    ORDER BY c.fecha DESC, c.hora DESC
");
$stmt->execute([$_SESSION["id_usuario"]]);
$citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

function puedeCancelar($fecha, $hora, $estado) {
    if ($estado === "cancelada" || $estado === "finalizada") {
        return false;
    }

    $fechaHoraCita = strtotime($fecha . " " . $hora);
    $ahora = time();
    $diferenciaHoras = ($fechaHoraCita - $ahora) / 3600;

    return $diferenciaHoras >= 2;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor ancho">
        <section class="card">
            <h1>Historial de citas</h1>
            <p>El cliente puede cancelar una cita con al menos 2 horas de anticipación.</p>

            <?php if (isset($_GET["cancelada"])): ?>
                <p class="alerta">La cita fue cancelada correctamente.</p>
            <?php endif; ?>

            <?php if (isset($_GET["error"])): ?>
                <p class="alerta"><?= htmlspecialchars($_GET["error"]) ?></p>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Servicio</th>
                        <th>Barbero</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($citas) === 0): ?>
                        <tr>
                            <td colspan="6">No tienes citas registradas.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($citas as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c["fecha"]) ?></td>
                            <td><?= htmlspecialchars($c["hora"]) ?></td>
                            <td><?= htmlspecialchars($c["servicio"]) ?></td>
                            <td><?= htmlspecialchars($c["barbero"]) ?></td>
                            <td><?= htmlspecialchars($c["estado"]) ?></td>
                            <td>
                                <?php if (puedeCancelar($c["fecha"], $c["hora"], $c["estado"])): ?>
                                    <a href="cancelar.php?id=<?= $c["id_cita"] ?>"
                                       onclick="return confirm('¿Deseas cancelar esta cita?')">
                                       Cancelar
                                    </a>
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
