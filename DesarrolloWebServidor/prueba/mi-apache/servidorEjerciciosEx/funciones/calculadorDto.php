<?php
$descuentos = [
    "100-200" => 10, 
    "200-300" => 20, 
    "300-400" => 30, 
    "400-500" => 40, 
    "500-600" => 50
];
function obtener_descuento($precio, $descuentos){
    $descuento = 0;
    foreach ($descuentos as $p) {
        if ($precio >= 100 && $precio <= 200){
            $descuento = $p;
            break;
        } elseif ($precio > 200 && $precio <= 300){
            $descuento = $p;
            break;
        } elseif ($precio > 300 && $precio <= 400){
            $descuento = $p;
            break;
        } elseif ($precio > 400 && $precio <= 500){
            $descuento = $p;
            break;
        } elseif ($precio > 500 && $precio <= 600){
            $descuento = $p;
            break;
        }
    }
    return $descuento;
}
function calcular_precio_final($precio, $descuentos){
    $arrayPrecioFinal = [];
    if (is_numeric($precio)) {
        $dto = obtener_descuento($precio, $descuentos);
        $precio_final = $precio -($precio*($dto/100));
        $arrayPrecioFinal [] = [
            "precioOriginal" => $precio,
            "descuento" => $dto,
            "precioFinal" => $precio_final
        ];
    }
    return $arrayPrecioFinal;
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["precio"])){
    $precio = htmlspecialchars($_POST["precio"]);
    $precioFinal = calcular_precio_final($precio,$descuentos);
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
    <form method="POST" >
        <h2>Calcular Descuento</h2>
        <label for="precio">Precio Original del Producto (€):</label>
        <input type="number" name="precio" step="0.01" required><br><br>
        <button type="submit">Calcular</button>
    </form>
</body>

</html>

<?php
    print "<br>";
    print_r($precioFinal);
?>