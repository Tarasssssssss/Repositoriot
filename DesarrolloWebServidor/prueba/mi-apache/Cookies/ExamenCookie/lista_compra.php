<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}
if (!isset($_SESSION["lista"])) {
    $_SESSION["lista"] = [];
}

if (isset($_POST["articulo"]) && isset($_POST["cantidad"])) {
    $nombre = $_POST["articulo"];
    $cantidad = $_POST["cantidad"];

    if ($cantidad > 0) {
        if (isset($_SESSION["lista"][$nombre])) {
            $_SESSION["lista"][$nombre] += $cantidad;
        } else {
            $_SESSION["lista"][$nombre] = $cantidad;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nombre</title>
</head>
<body>
    <h2>Lista de <?php echo ($_SESSION["usuario"]); ?></h2>
    <form action="" method="POST">
        <label for="articulo">Artículo</label>
        <input type="text" id="articulo" name="articulo" required>
        <label for="cantidad">Cantidad</label>
        <input type="number" id="cantidad" name="cantidad" min="1" required>
        <button type="submit">Agregar</button>
    </form>
    <?php if (!empty($_SESSION["lista"])): 
        $total = 0;
        foreach ($_SESSION["lista"] as $nombre => $cantidad) {
            echo htmlspecialchars($nombre) . " - Cantidad: $cantidad <br>";
            $total += $cantidad;
        }
    ?>
        <p>Total: <?php echo $total; ?></p>
    <?php else: ?>
        <p>No hay articulos</p>
    <?php endif; ?>
    <a href="logout.php">Cerrar sesion</a>
</body>
</html>