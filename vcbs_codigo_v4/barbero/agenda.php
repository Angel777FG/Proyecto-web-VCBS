<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "barbero") {
    header("Location: ../login.php");
    exit;
}

$id_barbero = $_SESSION["id_usuario"];

if (isset($_GET["finalizar"]) && is_numeric($_GET["finalizar"])) {
    $stmt = $pdo->prepare("
        UPDATE citas
        SET estado = 'finalizada'
        WHERE id_cita = ?
        AND id_barbero = ?
    ");
    $stmt->execute([(int) $_GET["finalizar"], $id_barbero]);
    header("Location: agenda.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.id_cita, c.fecha, c.hora, c.estado,
           CONCAT(cl.nombre, ' ', cl.apellido) AS cliente,
           cl.telefono,
           s.nombre AS servicio,
           s.duracion_min
    FROM citas c
    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN servicios s ON c.id_servicio = s.id_servicio
    WHERE c.id_barbero = ?
    ORDER BY c.fecha ASC, c.hora ASC
");
$stmt->execute([$id_barbero]);
$citas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda Barbero</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor ancho">
        <section class="card">
            <h1>Agenda asignada</h1>
            <p>Barbero: <?= htmlspecialchars($_SESSION["nombre"]) ?></p>

            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Teléfono</th>
                        <th>Servicio</th>
                        <th>Duración</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($citas) === 0): ?>
                        <tr><td colspan="8">No tienes citas asignadas.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($citas as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c["fecha"]) ?></td>
                            <td><?= htmlspecialchars($c["hora"]) ?></td>
                            <td><?= htmlspecialchars($c["cliente"]) ?></td>
                            <td><?= htmlspecialchars($c["telefono"]) ?></td>
                            <td><?= htmlspecialchars($c["servicio"]) ?></td>
                            <td><?= htmlspecialchars($c["duracion_min"]) ?> min</td>
                            <td><?= htmlspecialchars($c["estado"]) ?></td>
                            <td>
                                <?php if ($c["estado"] !== "finalizada" && $c["estado"] !== "cancelada"): ?>
                                    <a href="agenda.php?finalizar=<?= $c["id_cita"] ?>"
                                       onclick="return confirm('¿Confirmar atención finalizada?')">
                                       Finalizar
                                    </a>
                                <?php else: ?>
                                    No disponible
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <a class="btn peligro" href="../logout.php">Cerrar sesión</a>
        </section>
    </main>
</body>
</html>
