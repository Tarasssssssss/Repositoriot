<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        <label><input type="checkbox" name="aficiones[]" value="Futbol">Futbol</label>
        <label><input type="checkbox" name="aficiones[]" value="Baloncesto">Baloncesto</label>
        <label><input type="checkbox" name="aficiones[]" value="Natacion">Natacion</label>
        <label><input type="checkbox" name="aficiones[]" value="Padel">Padel</label>
        <br>
        <input type="submit" value="Enviar.">
    </form>
</body>

</html>
<?php
if($_SERVER["REQUEST_METHOD"] === "POST"??""){
    $aficones = $_POST["aficiones"];
    print "<h1>Opciones seleccionadas:</h1>";
    foreach ($aficones as $i) {
        print "Opcion: $i<br>";
    }
}
?>