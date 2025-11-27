<?php
session_start();
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" ?? "") {
    $usr = htmlspecialchars($_POST["usr"]);
    $pass = htmlspecialchars($_POST["pass"]);
    if ($usr == "hermi" && $pass == "123456") {
        header("Location: principal.php");
        $_SESSION["usr"] = $usr;
        exit;
    } else {
        $error = "<p style='color: red; font-weight: bold;'>Error la contraseña y usuario no coinciden</p>";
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
    <form method="post">
        <label>Introduce tu nombre de usuario: <input type="text" name="usr" required></label><br>
        <label>Introduce tu contraseña: <input type="password" name="pass" required minlength="5"></label><br>
        <input type="submit" value="Enviar.">
    </form>
    <?php print $error ?>
</body>

</html>