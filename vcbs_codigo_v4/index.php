<?php
session_start();

if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] === 'cliente') {
        header("Location: cliente/panel.php");
        exit;
    }
    if ($_SESSION['rol'] === 'admin') {
        header("Location: admin/panel.php");
        exit;
    }
    if ($_SESSION['rol'] === 'barbero') {
        header("Location: barbero/agenda.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vice City Barber Shop</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <section class="hero">
            <h1>Vice City Barber Shop</h1>
            <p>Sistema web de gestión de reservas para barbería.</p>
            <div class="acciones">
                <a class="btn" href="registro.php">Registrarse</a>
                <a class="btn secundario" href="login.php">Iniciar sesión</a>
            </div>
        </section>
    </main>
</body>
</html>
