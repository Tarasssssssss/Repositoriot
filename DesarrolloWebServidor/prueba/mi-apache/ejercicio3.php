<?php
    $error = "";
    $mensaje = "";
    if($_SERVER["REQUEST_METHOD"]=="POST"){ //$_SERVER["REQUEST_METHOD"] == "POST" significa que solo ejecutará la validación si el usuario presionó el botón Enviar.
        //htmlspecialchars() evita que el usuario pueda meter código HTML/JavaScript malicioso (XSS).
        // $_POST["comentario"] ?? "" obtiene el valor enviado desde el formulario.
        $comentario = htmlspecialchars($_POST["comentario"]??"");
        if(strlen($comentario)>=10){ // Si el comentario tiene 10 o más caracteres → se guarda un mensaje de éxito.
            $mensaje = "Comentario enviado con exito";
        }else{
            $error = "El comentario debe tener al menos 10 caracteres";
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
    <form method="post" action="">
        <textarea name="comentario" id="comentario" required rows="4"></textarea>
        <button type="submit">Enviar</button>
    </form>
    
    <?php if(!empty($error)) echo "<p style='color:red;'> Error: $error </p>"; else echo "<p style='color:green;'>$mensaje </p>"?>
</body>
</html>