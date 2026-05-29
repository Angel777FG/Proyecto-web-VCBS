<?php
session_start();
require_once "conexion.php";

$mensaje = "";

if (isset($_GET["registro"])) {
    $mensaje = "Cuenta creada correctamente. Ahora puedes iniciar sesión.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($correo === "" || $password === "") {
        $mensaje = "Debes ingresar correo y contraseña.";
    } else {
        $usuario = null;

        $stmt = $pdo->prepare("SELECT id_cliente AS id, nombre, correo, password_hash, 'cliente' AS rol FROM clientes WHERE correo = ?");
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            $stmt = $pdo->prepare("SELECT id_admin AS id, nombre, correo, password_hash, 'admin' AS rol FROM administradores WHERE correo = ?");
            $stmt->execute([$correo]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$usuario) {
            $stmt = $pdo->prepare("SELECT id_barbero AS id, nombre, correo, password_hash, 'barbero' AS rol FROM barberos WHERE correo = ?");
            $stmt->execute([$correo]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if ($usuario && password_verify($password, $usuario["password_hash"])) {
            $_SESSION["id_usuario"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["rol"] = $usuario["rol"];

            if ($usuario["rol"] === "admin") {
                header("Location: admin/panel.php");
            } elseif ($usuario["rol"] === "barbero") {
                header("Location: barbero/agenda.php");
            } else {
                header("Location: cliente/panel.php");
            }
            exit;
        } else {
            $mensaje = "Correo o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - VCBS</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <section class="card">
            <h1>Iniciar sesión</h1>

            <?php if ($mensaje): ?>
                <p class="alerta"><?= htmlspecialchars($mensaje) ?></p>
            <?php endif; ?>

            <form method="POST">
                <label>Correo</label>
                <input type="email" name="correo" required>

                <label>Contraseña</label>
                <input type="password" name="password" required>

                <button class="btn" type="submit">Entrar</button>
            </form>

            <p><a href="registro.php">Crear cuenta</a></p>
        </section>
    </main>
</body>
</html>
