<?php
session_start();
if (!isset($_SESSION["numSecreto"])) {
    $_SESSION["numSecreto"] = rand(1, 10);
}
$imprimir = "";

if (isset($_POST["numero"])) {
    $numero = $_POST["numero"];
    $numSecreto = $_SESSION["numSecreto"];

    if ($numero < $numSecreto) {
        $imprimir = "El numero secreto es mayor que $numero";
    } elseif ($numero > $numSecreto) {
        $mensaje = "El numero secreto es menor que $numero";
    } else {
        $imprimir = "Has ganado";
        unset($_SESSION["numSecreto"]);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nombre</title>
</head>
<body>
    <form method="post" action="">
        <label for="numero">Introduce numero:</label>
        <input type="number" id="numero" name="numero" min="1" max="10" required>
        <button type="submit">Adivinar</button>
    </form>
    <?php if ($imprimir) : ?>
        <p><?php echo $imprimir; ?></p>
    <?php endif; ?>
</body>
</html>