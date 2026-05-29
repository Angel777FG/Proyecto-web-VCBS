<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: historial.php?error=Cita inválida");
    exit;
}

$id_cita = (int) $_GET["id"];
$id_cliente = $_SESSION["id_usuario"];

$stmt = $pdo->prepare("
    SELECT *
    FROM citas
    WHERE id_cita = ?
    AND id_cliente = ?
");
$stmt->execute([$id_cita, $id_cliente]);
$cita = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cita) {
    header("Location: historial.php?error=Cita no encontrada");
    exit;
}

if ($cita["estado"] === "cancelada" || $cita["estado"] === "finalizada") {
    header("Location: historial.php?error=La cita no puede cancelarse");
    exit;
}

$fechaHoraCita = strtotime($cita["fecha"] . " " . $cita["hora"]);
$ahora = time();
$diferenciaHoras = ($fechaHoraCita - $ahora) / 3600;

if ($diferenciaHoras < 2) {
    header("Location: historial.php?error=No puedes cancelar con menos de 2 horas de anticipación");
    exit;
}

$stmt = $pdo->prepare("
    UPDATE citas
    SET estado = 'cancelada'
    WHERE id_cita = ?
    AND id_cliente = ?
");
$stmt->execute([$id_cita, $id_cliente]);

header("Location: historial.php?cancelada=1");
exit;
?>
