<?php
session_start();
require_once "../conexion.php";

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $precio = $_POST["precio"] ?? "";
    $duracion = $_POST["duracion_min"] ?? "";

    if ($nombre === "" || $precio === "" || $duracion === "") {
        $mensaje = "Nombre, precio y duración son obligatorios.";
    } else {
        if (!empty($_POST["id_servicio"])) {
            $stmt = $pdo->prepare("
                UPDATE servicios
                SET nombre = ?, descripcion = ?, precio = ?, duracion_min = ?
                WHERE id_servicio = ?
            ");
            $stmt->execute([$nombre, $descripcion, $precio, $duracion, $_POST["id_servicio"]]);
            $mensaje = "Servicio actualizado correctamente.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO servicios (nombre, descripcion, precio, duracion_min)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$nombre, $descripcion, $precio, $duracion]);
            $mensaje = "Servicio creado correctamente.";
        }
    }
}

if (isset($_GET["eliminar"]) && is_numeric($_GET["eliminar"])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM servicios WHERE id_servicio = ?");
        $stmt->execute([(int) $_GET["eliminar"]]);
        header("Location: servicios.php");
        exit;
    } catch (PDOException $e) {
        $mensaje = "No se puede eliminar el servicio porque tiene citas asociadas.";
    }
}

$servicioEditar = null;
if (isset($_GET["editar"]) && is_numeric($_GET["editar"])) {
    $stmt = $pdo->prepare("SELECT * FROM servicios WHERE id_servicio = ?");
    $stmt->execute([(int) $_GET["editar"]]);
    $servicioEditar = $stmt->fetch(PDO::FETCH_ASSOC);
}

$servicios = $pdo->query("SELECT * FROM servicios ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Servicios</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor ancho">
        <section class="card">
            <h1>CRUD de servicios</h1>

            <?php if ($mensaje): ?>
                <p class="alerta"><?= htmlspecialchars($mensaje) ?></p>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id_servicio" value="<?= htmlspecialchars($servicioEditar["id_servicio"] ?? "") ?>">

                <label>Nombre</label>
                <input type="text" name="nombre" required value="<?= htmlspecialchars($servicioEditar["nombre"] ?? "") ?>">

                <label>Descripción</label>
                <input type="text" name="descripcion" value="<?= htmlspecialchars($servicioEditar["descripcion"] ?? "") ?>">

                <label>Precio</label>
                <input type="number" name="precio" required value="<?= htmlspecialchars($servicioEditar["precio"] ?? "") ?>">

                <label>Duración en minutos</label>
                <input type="number" name="duracion_min" required value="<?= htmlspecialchars($servicioEditar["duracion_min"] ?? "") ?>">

                <button class="btn" type="submit">
                    <?= $servicioEditar ? "Actualizar servicio" : "Crear servicio" ?>
                </button>

                <?php if ($servicioEditar): ?>
                    <a class="btn secundario" href="servicios.php">Cancelar edición</a>
                <?php endif; ?>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Duración</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($servicios as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s["nombre"]) ?></td>
                            <td><?= htmlspecialchars($s["descripcion"]) ?></td>
                            <td>$<?= number_format($s["precio"], 0, ",", ".") ?></td>
                            <td><?= htmlspecialchars($s["duracion_min"]) ?> min</td>
                            <td>
                                <a href="servicios.php?editar=<?= $s["id_servicio"] ?>">Editar</a> |
                                <a href="servicios.php?eliminar=<?= $s["id_servicio"] ?>" onclick="return confirm('¿Eliminar servicio?')">Eliminar</a>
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
