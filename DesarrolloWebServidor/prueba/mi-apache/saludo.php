<?php
    $error = "";
    //Para saber cuando el usuario ha hecho clic  en el boton enviar
    if($_SERVER["REQUEST_METHOD"]==="POST"){
        //Almaceno en una variable lo que ha escrito usuario
        // utilizo el operador de coalesencia nula
        $nombre = trim($_POST["nombre"]??"");
        if($nombre == "")
            $error = "No has escrito tu nombre";
        else echo "Hola, $nombre";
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
    <form action="" method="post">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre">
        <input type="submit" value="Enviar">
    </form>
    <p style="color:red;"]><?php if(!empty($error)) echo "Error: $error"?></p>
</body>
</html>
