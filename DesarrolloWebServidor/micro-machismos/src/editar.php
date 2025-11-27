<?php
require_once "config.php";


if (isset($_GET["id"])){
    $id = $_GET["id"];

    $consulta = "SELECT * FROM productos WHERE id=?";
    $smt= $pdo->prepare($consulta);
    
    $smt->execute([$id]);
    $producto = $smt->fetch();
    $nombre = $producto["Nombre"];
    $precio = $producto["Precio"];
    $stock = $producto["Stock"]; 
}

/* Si se ha enviado el formulario */
if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $nombre = htmlspecialchars(trim($_POST["nombre"]));
    $precio = htmlspecialchars(trim($_POST["precio"]));
    $stock = htmlspecialchars(trim($_POST["stock"]));
    $id = $_POST["id"];

    /* Ahora hay que introducir los datos del nuevo producto en la BD */
    $consulta = "UPDATE productos SET Nombre=?, Precio=?, Stock=? WHERE id=?";

    /* Preparamos la consulta para evitar inyección SQL*/
    $smt = $pdo->prepare($consulta);

    $smt->execute([$nombre, $precio, $stock, $id]);

    header("Location:index.php");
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
    <h2>Editar producto</h2>
    <form method="POST">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value= <?=$nombre?> required>
        <br><br>
        <label for="precio">Precio</label>
        <input type="number" name="precio" id="precio" value= <?=$precio?> required>
        <br><br>
        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" value= <?=$stock?> required>
        <br><br>
        <input type="hidden" value = <?=$id?> name="id">
        <input type="submit" value="Enviar">
    </form>
    <br><br>
    <a href="index.php">⬅️Volver al listado</a>
</body>
</html>