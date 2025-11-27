<?php
    $productos = [
        ["nombre" => "baqueros", "precio" => 50, "cantidad" => 2],
        ["nombre" => "camisa", "precio" => 15, "cantidad" => 5],
        ["nombre" => "gorra", "precio" => 10, "cantidad" => 3],
    ];

    function mostrarProductos($productos) {
        echo "Listado de productos: <br>";
        foreach ($productos as $producto) {
            echo $producto["nombre"] . " => Precio: $" . $producto["precio"] . " => Cantidad: " . $producto["cantidad"] . "<br>";
        }
        echo "\n";
    }
    function calcularTotal($productos) {
        $total = 0;
        foreach ($productos as $producto) {
            $total += $producto["precio"] * $producto["cantidad"];
        }
        return $total;
    }

    function aplicarDescuento($total, $porcentaje) {
        return $total * (1 - $porcentaje / 100);
    }
    mostrarProductos($productos);
    echo "<br>";

    $sinDescuento = calcularTotal($productos);
    echo "Total sin descuento: " . $sinDescuento;
    echo "<br>";

    $descuento = 10;
    $conDescuento = aplicarDescuento($sinDescuento, $descuento);
    echo "Total con descuento del $descuento% : " . $conDescuento;
?>