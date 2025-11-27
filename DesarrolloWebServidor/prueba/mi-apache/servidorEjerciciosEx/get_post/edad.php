<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST"??"") {
        $edad = $_POST["edad"];
        if (isset($edad)) {
            $res = $edad;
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
        <label for="edad">Edad: </label>
        <input type="number" min="0" name="edad">
        <input type="submit" value="Enviar">
    </form>
    
    <?php if(!empty($res)) : ?>
        <p style="font-weight: bold; color: green;"> <?php echo "Tienes ".$res." años" ?></p>
    <?php endif; ?>
</body>
</html>