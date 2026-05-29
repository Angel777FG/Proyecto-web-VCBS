<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_barbero = $_POST["id_barbero"] ?? "";
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";
    $especialidad = trim($_POST["especialidad"] ?? "");
    $horario = trim($_POST["horario"] ?? "");

    if ($nombre === "" || $apellido === "" || $correo === "") {
        $mensaje = "Nombre, apellido y correo son obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo no tiene formato válido.";
    } else {
        try {
            if ($id_barbero !== "") {
                if ($password !== "") {
                    if (strlen($password) < 8) {
                        $mensaje = "La contraseña debe tener mínimo 8 caracteres.";
                    } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("
                            UPDATE barberos
                            SET nombre = ?, apellido = ?, correo = ?, password_hash = ?, especialidad = ?, horario = ?
                            WHERE id_barbero = ?
                        ");
                        $stmt->execute([$nombre, $apellido, $correo, $hash, $especialidad, $horario, $id_barbero]);
                        $mensaje = "Barbero actualizado correctamente.";
                    }
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE barberos
                        SET nombre = ?, apellido = ?, correo = ?, especialidad = ?, horario = ?
                        WHERE id_barbero = ?
                    ");
                    $stmt->execute([$nombre, $apellido, $correo, $especialidad, $horario, $id_barbero]);
                    $mensaje = "Barbero actualizado correctamente.";
                }
            } else {
                if ($password === "") {
                    $mensaje = "Para crear un barbero debes ingresar contraseña.";
                } elseif (strlen($password) < 8) {
                    $mensaje = "La contraseña debe tener mínimo 8 caracteres.";
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("
                        INSERT INTO barberos (nombre, apellido, correo, password_hash, especialidad, horario)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$nombre, $apellido, $correo, $hash, $especialidad, $horario]);
                    $mensaje = "Barbero creado correctamente.";
                }
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $mensaje = "No se pudo guardar: el correo ya existe o hay datos relacionados.";
            } else {
                $mensaje = "Error al guardar el barbero.";
            }
        }
    }
}

if (isset($_GET["eliminar"]) && is_numeric($_GET["eliminar"])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM barberos WHERE id_barbero = ?");
        $stmt->execute([(int) $_GET["eliminar"]]);
        header("Location: barberos.php");
        exit;
    } catch (PDOException $e) {
        $mensaje = "No se puede eliminar el barbero porque tiene citas asociadas.";
    }
}

$barberoEditar = null;
if (isset($_GET["editar"]) && is_numeric($_GET["editar"])) {
    $stmt = $pdo->prepare("SELECT * FROM barberos WHERE id_barbero = ?");
    $stmt->execute([(int) $_GET["editar"]]);
    $barberoEditar = $stmt->fetch(PDO::FETCH_ASSOC);
}

$barberos = $pdo->query("SELECT * FROM barberos ORDER BY nombre, apellido")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Barberos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor ancho">
        <section class="card">
            <h1>CRUD de barberos</h1>

            <?php if ($mensaje): ?>
                <p class="alerta"><?= htmlspecialchars($mensaje) ?></p>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id_barbero" value="<?= htmlspecialchars($barberoEditar["id_barbero"] ?? "") ?>">

                <label>Nombre</label>
                <input type="text" name="nombre" required value="<?= htmlspecialchars($barberoEditar["nombre"] ?? "") ?>">

                <label>Apellido</label>
                <input type="text" name="apellido" required value="<?= htmlspecialchars($barberoEditar["apellido"] ?? "") ?>">

                <label>Correo</label>
                <input type="email" name="correo" required value="<?= htmlspecialchars($barberoEditar["correo"] ?? "") ?>">

                <label>Contraseña <?= $barberoEditar ? "(dejar en blanco para mantener la actual)" : "" ?></label>
                <input type="password" name="password" <?= $barberoEditar ? "" : "required" ?> minlength="8">

                <label>Especialidad</label>
                <input type="text" name="especialidad" value="<?= htmlspecialchars($barberoEditar["especialidad"] ?? "") ?>">

                <label>Horario</label>
                <input type="text" name="horario" value="<?= htmlspecialchars($barberoEditar["horario"] ?? "") ?>">

                <button class="btn" type="submit">
                    <?= $barberoEditar ? "Actualizar barbero" : "Crear barbero" ?>
                </button>

                <?php if ($barberoEditar): ?>
                    <a class="btn secundario" href="barberos.php">Cancelar edición</a>
                <?php endif; ?>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Especialidad</th>
                        <th>Horario</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($barberos as $b): ?>
                        <tr>
                            <td><?= htmlspecialchars($b["nombre"] . " " . $b["apellido"]) ?></td>
                            <td><?= htmlspecialchars($b["correo"]) ?></td>
                            <td><?= htmlspecialchars($b["especialidad"]) ?></td>
                            <td><?= htmlspecialchars($b["horario"]) ?></td>
                            <td>
                                <a href="barberos.php?editar=<?= $b["id_barbero"] ?>">Editar</a> |
                                <a href="barberos.php?eliminar=<?= $b["id_barbero"] ?>"
                                   onclick="return confirm('¿Eliminar barbero?')">
                                   Eliminar
                                </a>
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
