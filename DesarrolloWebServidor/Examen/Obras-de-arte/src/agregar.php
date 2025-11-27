<?php
require_once "config.php";


if($_SERVER["REQUEST_METHOD"] === "POST"){
    $titulo = ($_POST["titulo"]);
    $autor = ($_POST["autor"]);
    $anio_creacion = ($_POST["anio_creacion"]);
    $tipo = ($_POST["tipo"]);
    $ubicacion = ($_POST["ubicacion"]);
    

    $consulta = "INSERT INTO obras (titulo, autor, anio_creacion, ubicacion) VALUES ($titulo, $autor, $anio_creacion, $tipo, $ubicacion)";
    $smt = $pdo->prepare($consulta);
    $smt->execute([$titulo, $autor, $anio_creacion, $tipo, $ubicacion]);

    echo "<div class='alert alert-seccess'>👌El producto $producto se ha hañadido con exito</div>";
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
    <h2 class="text-center">Agregar obra de arte</h2>
    <form method="post">
        <label for="nombre" class="form-label">Titulo</label>
        <input type="text" class="form-control" name="titulo" id="titulo" required><br><br>
        <label for="precio" class="form-label">Autor</label>
        <input type="text" class="form-control" name="autor" id="autor" required><br><br>
        <label for="stock" class="form-label">Año de Creacion</label>
        <input type="number" class="form-control" name="anio" id="anio" required><br><br>
        <label for="stock" class="form-label">Tipo</label>
        <input type="text" class="form-control" name="tipo" id="tipo" required><br><br>
        <label for="stock" class="form-label">Ubicacion</label>
        <input type="text" class="form-control" name="ubicacion" id="ubicacion" required><br><br>
        <input type="submit" class="btn btn-success" value="Agregar la obra">
    </form><br>
    <a href="index.php" class="btn btn-light">⬅️Volver al listado</a>
