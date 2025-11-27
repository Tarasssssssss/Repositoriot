<?php
if ($_SERVER["REQUEST_METHOD"] === "POST"??"") {
    $comentario = htmlspecialchars($_POST["comentario"]);
    if(isset($comentario)) $res = $comentario;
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
        <label for="comentario">Comentario: </label>
        <textarea style="font-family:Arial, Helvetica, sans-serif" name="comentario" placeholder="Introduce tu comentario"></textarea>
        <input type="submit" value="enviar">
    </form>
    <?php if(!empty($res)) : ?>
        <p style="font-weight: bold;"><?php print "Su comentatrio:<br>$res<br>Ha sido enviado con exito." ?></p>
    <?php endif; ?>
</body>
</html>