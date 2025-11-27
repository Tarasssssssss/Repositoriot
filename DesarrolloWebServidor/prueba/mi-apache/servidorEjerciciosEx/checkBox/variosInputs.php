<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        <label for="">Suscripcion: <input type="checkbox" name="seleccion[]" value="Esta suscrito"></label><br>
        <label for="">Masculino: <input type="radio" name="seleccion[]" value="Masculino"></label>
        <label for="">Femenino: <input type="radio" name="seleccion[]" value="Femenino"></label><br>
        <label for="">Nombre: <input type="text" name="seleccion[]" required></label>
        <input type="submit" value="Enviar.">
    </form>
</body>

</html>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST"??"") {
    $res = $_POST["seleccion"];
    print "<h1>Seleccion:</h1>";
    foreach ($res as $seleccion) {
        print "$seleccion<br>";
    }
}
?>