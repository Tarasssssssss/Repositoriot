<?php
require_once "config.php";

// Si se ha enviado el formulario
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $titulo = htmlspecialchars(trim($_POST["titulo"]));
    $autor = htmlspecialchars(trim($_POST["autor"]));
    $anio = htmlspecialchars(trim($_POST["anio_creacion"]));
    $tipo = htmlspecialchars(trim($_POST["tipo"]));
    $ubicacion = htmlspecialchars(trim($_POST["ubicacion"]));

    // Introducir el nuevo producto en la base de datos
    $consulta = "INSERT INTO obras (titulo, autor, anio_creacion, tipo, ubicacion) VALUES (?, ?, ?, ?, ? )";
    // Preparar y ejecutar la consulta
    $smt = $pdo->prepare($consulta);
    $smt->execute([$titulo, $autor, $anio, $tipo, $ubicacion]);

    echo "<div class='alert alert-seccess'>👌El producto $titulo se ha hañadido con exito</div>";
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
        <div>
            <label for="nombre" class="form-label">Titulo</label>
            <input type="text" class="form-control" name="titulo" id="titulo" required><br><br>
        </div>
        <div>
            <label for="precio" class="form-label">Autor</label>
            <input type="number" class="form-control" name="autor" id="autor" required><br><br>
        </div>
        <div>
            <label for="stock" class="form-label">Anio</label>
            <input type="number" class="form-control" name="anio_creacion" id="anio_creacion" required><br><br>
        </div>
        <div>
            <label for="stock" class="form-label">Tipo</label>
            <select name="tipo" id="">
                <option value="Pintura">Pintura</option>
                <option value="Grabado">Grabado</option>
                <option value="Escultura">Escultura</option>
                <option value="Fotografia">Fotografia</option>
            </select>
            <!--<input type="number" class="form-control" name="stock" id="stock" required><br><br>-->
        </div>
        <div>
            <label for="stock" class="form-label">Ubicacion</label>
            <input type="number" class="form-control" name="ubicacion" id="ubicacion" required><br><br>
        </div>
        <input type="submit" class="btn btn-success" value="Enviar">
    </form><br>
    <a href="index.php" class="btn btn-light">⬅️Volver al listado</a>
