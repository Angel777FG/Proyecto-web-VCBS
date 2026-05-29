<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: ../login.php");
    exit;
}

$mensaje = "";

$servicios = $pdo->query("SELECT * FROM servicios ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$barberos = $pdo->query("SELECT * FROM barberos ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_cliente = $_SESSION["id_usuario"];
    $id_servicio = $_POST["id_servicio"] ?? "";
    $id_barbero = $_POST["id_barbero"] ?? "";
    $fecha = $_POST["fecha"] ?? "";
    $hora = $_POST["hora"] ?? "";

    if (!$id_servicio || !$id_barbero || !$fecha || !$hora) {
        $mensaje = "Debes completar todos los campos.";
    } elseif ($fecha < date("Y-m-d")) {
        $mensaje = "No puedes agendar una fecha pasada.";
    } elseif ($hora < "09:00" || $hora > "20:00") {
        $mensaje = "Las reservas solo pueden realizarse entre 09:00 y 20:00.";
    } else {
        $stmt = $pdo->prepare("
            SELECT id_cita 
            FROM citas 
            WHERE id_barbero = ? AND fecha = ? AND hora = ? AND estado <> 'cancelada'
        ");
        $stmt->execute([$id_barbero, $fecha, $hora]);

        if ($stmt->fetch()) {
            $mensaje = "Ese horario ya está ocupado para el barbero seleccionado.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO citas (id_cliente, id_barbero, id_servicio, fecha, hora, estado)
                VALUES (?, ?, ?, ?, ?, 'pendiente')
            ");
            $stmt->execute([$id_cliente, $id_barbero, $id_servicio, $fecha, $hora]);

            $mensaje = "Reserva creada correctamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar cita</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <section class="card">
            <h1>Agendar cita</h1>

            <?php if ($mensaje): ?>
                <p class="alerta"><?= htmlspecialchars($mensaje) ?></p>
            <?php endif; ?>

            <form method="POST">
                <label>Servicio</label>
                <select name="id_servicio" required>
                    <option value="">Seleccione</option>
                    <?php foreach ($servicios as $s): ?>
                        <option value="<?= $s["id_servicio"] ?>">
                            <?= htmlspecialchars($s["nombre"]) ?> - $<?= number_format($s["precio"], 0, ",", ".") ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Barbero</label>
                <select name="id_barbero" required>
                    <option value="">Seleccione</option>
                    <?php foreach ($barberos as $b): ?>
                        <option value="<?= $b["id_barbero"] ?>">
                            <?= htmlspecialchars($b["nombre"] . " " . $b["apellido"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Fecha</label>
                <input type="date" name="fecha" required min="<?= date("Y-m-d") ?>">

                <label>Hora</label>
                <input type="time" name="hora" required min="09:00" max="20:00">

                <button class="btn" type="submit">Confirmar reserva</button>
            </form>

            <p><a href="panel.php">Volver</a></p>
        </section>
    </main>
</body>
</html>
