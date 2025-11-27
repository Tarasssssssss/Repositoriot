<?php
$cookieColor = "color_fondo";

// Guardar color si se envía desde el formulario
if(isset($_POST['color'])) {
    $color = $_POST['color'];
    setcookie($cookieColor, $color, time() + 86400); // Cookie válida 24h
} else {
    // Si existe cookie, usar su valor
    $color = isset($_COOKIE[$cookieColor]) ? $_COOKIE[$cookieColor] : "white";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fondo Personalizado</title>
</head>
<body bgcolor="<?php echo $color; ?>">
    <h1>Selecciona el color de fondo</h1>
    <form method="post">
        <select name="color">
            <option value="white" <?php if($color=="white") echo "selected";?>>Blanco</option>
            <option value="red" <?php if($color=="red") echo "selected";?>>Rojo</option>
            <option value="blue" <?php if($color=="blue") echo "selected";?>>Azul</option>
            <option value="green" <?php if($color=="green") echo "selected";?>>Verde</option>
            <option value="yellow" <?php if($color=="yellow") echo "selected";?>>Amarillo</option>
        </select>
        <button type="submit">Cambiar fondo</button>
    </form>
</body>
</html>