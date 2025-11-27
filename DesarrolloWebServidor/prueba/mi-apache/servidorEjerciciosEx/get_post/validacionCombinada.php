<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="nombre">Introduce tu nombre: </label>
        <input type="text" name="nombre" required>
        <br>
        <label for="email">Introduce tu email: </label>
        <input type="email" name="email" required>
        <br>
        <input type="submit" value="Enviar.">
        
    </form>
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST"??"") {
    $nombre = htmlspecialchars($_POST["nombre"]);
    $email = htmlspecialchars($_POST["email"]);
    if (isset($nombre) && isset($email)) {
        print "Su nombre: $nombre <br>Su email: $email.";
    }
}
?>