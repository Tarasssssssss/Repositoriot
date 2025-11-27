<?php
    session_start();
    $error = "";
    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $usuario = htmlspecialchars($_POST["usuario"]??"");
        $pass = htmlspecialchars($_POST["pass"]??"");
        $_SESSION["usuario"] = $usuario; 

        if($usuario == "hermi" && $pass == "12345678"){
            header("Location: principal.php");
            exit;
        }else{
            $error = "El usuario y/o la contraseña no son vàlidos";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?> method="post">
        <label for="usuario">Usuario</label>
        <input type="text" name="usuario" id="usuario" require minlength="5"><br>
        <label for="pass">Contraseña</label>
        <input type="password" name="pass" id="pass" require minlength="8"><br>
        <button type="submit">Enviar</button>
    </form>
    <?php if($error) echo "<p style='color:red;'> ERROR: $error </p>";?>
</body>
</html>