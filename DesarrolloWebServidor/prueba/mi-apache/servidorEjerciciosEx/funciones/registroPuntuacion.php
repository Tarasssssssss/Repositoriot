<?php
$ranking = [
    ["nombre" => "Alice", "puntuacion" => 900],
    ["nombre" => "Julian", "puntuacion" => 600],
    ["nombre" => "Pepe", "puntuacion" => 100],
    ["nombre" => "Paco", "puntuacion" => 300],
];
$res = "";
function registrar_puntuacion($nombre, $puntuacion, &$ranking_array)
{
    $res = "";
    if (is_numeric($puntuacion) && ($puntuacion >= 1 && $puntuacion <= 1000)) {
        $ranking_array[] = ["nombre" => $nombre, "puntuacion" => $puntuacion];
        $res = "La puntuacion ha sido añadida con exito.";
    } else {
        $res = "Error. La puntuacion debe ser un numero, mayor que 1 y menor que 1000.";
    }
    return $res;
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombre"]) && isset($_POST["puntuacion"])) {
    $nombre = trim(htmlspecialchars($_POST["nombre"]));
    $puntuacion = trim(htmlspecialchars($_POST["puntuacion"]));
    $res = registrar_puntuacion($nombre, $puntuacion, $ranking);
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
    <form method="POST">
        <h2>Nuevo Registro</h2>
        <label for="nombre">Nombre del Jugador:</label>
        <input type="text" name="nombre" required><br><br>

        <label for="puntuacion">Puntuación (1-1000):</label>
        <input type="number" name="puntuacion" required><br><br>

        <button type="submit">Guardar Puntuación</button>
    </form>
</body>

</html>

<?php
print "<br> $res <br><br>";
if (!empty($ranking)) {
    
    foreach ($ranking as $jugador) {
        print $jugador["nombre"] . " tiene una puntuacion de " . $jugador["puntuacion"] . "<br>";
    }
}
?>