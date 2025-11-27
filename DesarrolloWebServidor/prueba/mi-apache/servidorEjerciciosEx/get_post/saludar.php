<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $hola = $_GET["saludar"];
    if (isset($hola)) {
        echo $hola;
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
    <form action="" method="GET">
        <label for="">Saludo: </label>
        <input type="text" name="saludar" placeholder="holi">
    </form>
</body>
</html>