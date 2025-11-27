<?php
require_once "config.php";
include "header.php";

/* Si se ha enviado el formulario */
if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $nombre = htmlspecialchars(trim($_POST["nombre"]));
    $precio = htmlspecialchars(trim($_POST["precio"]));
    $stock = htmlspecialchars(trim($_POST["stock"]));

    /* Ahora hay que introducir los datos del nuevo producto en la BD */
    $consulta = "INSERT INTO productos (Nombre, Precio, Stock) VALUES (?, ?, ?)";

    /* Preparamos la consulta para evitar inyección SQL*/
    $smt = $pdo->prepare($consulta);

    $smt->execute([$nombre, $precio, $stock]);
    echo "<div class='alert alert-success'>👌El producto $nombre se ha añadido con éxito</div>";
    #header("Location:index.php");
    #exit;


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
    <h2>Agregar producto</h2>
    <form method="POST">
        <div class = "mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" name="nombre" id="nombre" required class="form-control">
        </div>

        <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" name="precio" id="precio" required class="form-control">
        </div>

        <div class="mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input type="number" name="stock" id="stock" required class="form-control">
        </div>
        <input type="submit" value="Enviar" class="btn btn-success">
        <a class="btn btn-primary" href="index.php">⬅️Volver al listado</a>
    </form>
       
<?php include "footer.php";?>