<?php
if(isset($_COOKIE['carrito'])) {
    $carrito = unserialize($_COOKIE['carrito']);
} else {
    $carrito = [];
}

if(isset($_POST['nombre']) && isset($_POST['precio'])) {
    $producto = ['nombre'=>$_POST['nombre'], 'precio'=>floatval($_POST['precio'])];
    $carrito[] = $producto;
    setcookie('carrito', serialize($carrito), time()+86400);
    header("Location: carrito.php");
    exit;
}

echo "<h2>Carrito de Compras</h2>";
$total = 0;
if(!empty($carrito)) {
    echo "<ul>";
    foreach($carrito as $item) {
        echo "<li>{$item['nombre']} - \$".number_format($item['precio'],2)."</li>";
        $total += $item['precio'];
    }
    echo "</ul>";
    echo "<strong>Total: \$".number_format($total,2)."</strong>";
} else {
    echo "El carrito está vacío.";
}
?>
<br><a href="carrito.html">Agregar más productos</a>