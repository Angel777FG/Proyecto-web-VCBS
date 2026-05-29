<?php
session_start();
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nombre === "" || $apellido === "" || $correo === "" || $password === "") {
        $mensaje = "Todos los campos obligatorios deben completarse.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo no tiene formato válido.";
    } elseif (strlen($password) < 8) {
        $mensaje = "La contraseña debe tener mínimo 8 caracteres.";
    } else {
        $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE correo = ?");
        $stmt->execute([$correo]);

        if ($stmt->fetch()) {
            $mensaje = "El correo ya está registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO clientes (nombre, apellido, correo, telefono, password_hash, fecha_registro)
                VALUES (?, ?, ?, ?, ?, CURDATE())
            ");
            $stmt->execute([$nombre, $apellido, $correo, $telefono, $hash]);

            header("Location: login.php?registro=ok");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - VCBS</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script defer src="js/validaciones.js"></script>
</head>
<body>
    <main class="contenedor">
        <section class="card">
            <h1>Registro de cliente</h1>

            <?php if ($mensaje): ?>
                <p class="alerta"><?= htmlspecialchars($mensaje) ?></p>
            <?php endif; ?>

            <form method="POST" id="formRegistro">
                <label>Nombre</label>
                <input type="text" name="nombre" required>

                <label>Apellido</label>
                <input type="text" name="apellido" required>

                <label>Correo</label>
                <input type="email" name="correo" required>

                <label>Teléfono</label>
                <input type="text" name="telefono">

                <label>Contraseña</label>
                <input type="password" name="password" minlength="8" required>

                <button class="btn" type="submit">Crear cuenta</button>
            </form>

            <p><a href="login.php">Ya tengo cuenta</a></p>
        </section>
    </main>
</body>
</html>
