<?php
require_once "config.php";
include "header.php";
// Si se ha enviado el formulario
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nombre = htmlspecialchars(trim($_POST["nombre"]));
    $precio = htmlspecialchars(trim($_POST["precio"]));
    $stock = htmlspecialchars(trim($_POST["stock"]));

    // Introducir el nuevo producto en la base de datos
    $consulta = "INSERT INTO productos (Nombre, Precio, Stock) VALUES (?, ?, ? )";
    // Preparar y ejecutar la consulta
    $smt = $pdo->prepare($consulta);
    $smt->execute([$nombre, $precio, $stock]);

    echo "<div class='alert alert-seccess'>👌El producto $producto se ha hañadido con exito</div>";
    // Redirigir al usuario a la página principal
    /*header("Location: index.php");*/
    // Terminar el script para evitar que se siga ejecutando
    /*exit;*/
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
    <h2 class="text-center">Agregar Producto</h2>
    <form method="post">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" name="nombre" id="nombre" required><br><br>
        <label for="precio" class="form-label">Precio</label>
        <input type="number" class="form-control" name="precio" id="precio" required><br><br>
        <label for="stock" class="form-label">Stock</label>
        <input type="number" class="form-control" name="stock" id="stock" required><br><br>
        <input type="submit" class="btn btn-success" value="Agregar Producto">
    </form><br>
    <a href="index.php" class="btn btn-light">⬅️Volver al listado</a>
<?php 
include "footer.php";
?>