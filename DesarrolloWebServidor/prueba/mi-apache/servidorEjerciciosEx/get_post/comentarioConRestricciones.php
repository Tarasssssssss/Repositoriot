<?php
$res = "";
if ($_SERVER["REQUEST_METHOD"] === "POST"??"") {
    $comentario = $_POST["comentario"];
    if (!empty($comentario) && strlen($comentario)>10 ) {
        $res = "Su comentario:<br>'$comentario'<br>Ha sido enviado con exito.";
    } else {
        $res = "<p style='color: red; font-weight: bold;'>Error su comentario no es valido.</p>";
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
        <label for="">Comentario: </label>
        <textarea name="comentario" id="" minlength="10" placeholder="Escribe aqui tu comentario."></textarea>
        <input type="submit" value="Enviar.">
    </form>
    <?php print $res ?>
</body>
</html>