<?php
    $productos = [
        "portatil" => 1200.34,
        "teclado" => 110.45,
        "raton" => 56
    ];

    $res = "";
    function buscar_producto($nombre, $lista){
         
        if (array_key_exists($nombre,$lista)) { //Con array key exists devuelve true si la clave existe.
            $res = "<p style='color: green; font-weight: bold;'>El precio del producto $nombre es $lista[$nombre]</p>";
        } else {
            $res = "<p style='color: red; font-weight: bold;'>El $nombre no aparece en la lista.</p>";
        }
        return $res;    
    }
    if ($_SERVER["REQUEST_METHOD"] === "GET"??"" && isset($_GET["producto"])) {
        $nombre = htmlspecialchars($_GET["producto"]);
        $res = buscar_producto($nombre, $productos);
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
    <form method="GET">
        <label for="producto">Introduce el nombre del producto:</label>
        <input type="text" name="producto" id="producto" required>
        <button type="submit">Buscar</button>
    </form>
</body>

</html>

<?php
    if (!empty($res)) {
        print $res;
    }
?>