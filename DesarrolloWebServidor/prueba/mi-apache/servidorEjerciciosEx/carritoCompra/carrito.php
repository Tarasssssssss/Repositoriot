<?php
session_start();
$arrayProductos = ["raton", "monitor", "cpu", "tablet"];
if ($_SERVER["REQUEST_METHOD"] === "POST" ?? "") {
    if (!isset($_SESSION['productos'])) {
        $_SESSION['productos'] = [];
    }
    foreach ($arrayProductos as $producto) {
        $productoAux = isset($_POST[$producto]);
        if (in_array($productoAux, $arrayProductos)) {
            $_SESSION["productos"][] = $producto;
        }
    }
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
    <form action="" method="POST">
        <button type="submit" name="raton" value="raton">
            <img src="/containerPhp/directorio/raton.jpg" width="300px" height="300px" alt="raton_btn">
        </button>
        <button type="submit" name="cpu" value="cpu">
            <img src="/containerPhp/directorio/cpu.jpg" width="300px" height="300px" alt="raton_btn">
        </button>
        <button type="submit" name="monitor" value="monitor">
            <img src="/containerPhp/directorio/monitor.jpg" width="300px" height="300px" alt="raton_btn">
        </button>
        <button type="submit" name="tablet" value="tablet">
            <img src="/containerPhp/directorio/tablet.jpg" width="300px" height="300px" alt="raton_btn">
        </button>
    </form>
    <?php
    print "<h1>Carrito de la compra: </h1>";
    foreach ($_SESSION["productos"] as $producto) {
        print "$producto, ";
    }
    ?>
</body>

</html>