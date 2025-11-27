<?php
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["num"])) {
    $num = $_GET["num"];
    $arrayRandom = [];
    for ($i = 0; $i < $num; $i++) {
        $random = rand(1, 30);
        $arrayRandom[] = $random;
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
    <form method="get">
        <label for="">Num de tº: <input type="number" name="num" min="1" max="30" required></label>
        <input type="submit" value="Enviar.">
    </form>
</body>

</html>

<?php
if (!empty($arrayRandom)) {
    print "<br>";
    sort($arrayRandom);
    print_r($arrayRandom);
    print "<br><br>";
    rsort($arrayRandom);
    print_r($arrayRandom);
}
?>