<?php
require_once "config.php";

if(isset($_GET["id"])){
    $id = $_GET["id"];

    $consulta = "SELECT * FROM productos WHERE id=?";
    $smt = $pdo->prepare($consulta);
    $smt->execute([$id]);

    $producto = $smt->fetch();
    $nombre = $producto["Nombre"];
    $precio = $producto["Precio"];
    $stock = $producto["Stock"];

}


// Si se ha enviado el formulario
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nombre = htmlspecialchars(trim($_POST["nombre"]));
    $precio = htmlspecialchars(trim($_POST["precio"]));
    $stock = htmlspecialchars(trim($_POST["stock"]));
    $id = $_POST["id"];

    // Introducir el nuevo producto en la base de datos
    $consulta = "UPDATE productos SET Nombre=?, Precio=?, Stock=? WHERE id=?";
    // Preparar y ejecutar la consulta
    $smt = $pdo->prepare($consulta);
    $smt->execute([$nombre, $precio, $stock, $id]);
    // Redirigir al usuario a la página principal
    header("Location: index.php");
    // Terminar el script para evitar que se siga ejecutando
    exit;

    



}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Editar Producto</h2>
    <form method="post">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value=<?= $nombre ?> required><br><br>
        <label for="precio">Precio</label>
        <input type="number" name="precio" id="precio" value=<?= $precio ?> required><br><br>
        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" value=<?= $stock ?> required><br><br>
        <input type="hidden" value= <?= $id ?> name="id">
        <input type="submit" value="Agregar Producto">


    </form><br>
    <a href="index.php">⬅️Volver al listado</a>
</body>
</html>