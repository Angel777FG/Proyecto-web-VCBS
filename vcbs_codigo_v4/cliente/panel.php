<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "cliente") {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cliente</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <section class="card">
            <h1>Bienvenido, <?= htmlspecialchars($_SESSION["nombre"]) ?></h1>
            <p>Panel del cliente.</p>

            <a class="btn" href="reservar.php">Agendar cita</a>
            <a class="btn secundario" href="historial.php">Ver historial</a>
            <a class="btn peligro" href="../logout.php">Cerrar sesión</a>
        </section>
    </main>
</body>
</html>
