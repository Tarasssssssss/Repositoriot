<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Edad</title>
</head>
<body>
    <?php
    $mensaje = ""; 

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['edad']) && is_numeric($_POST['edad']) && $_POST['edad'] >= 0) {
            $edad = intval($_POST['edad']); 
            $mensaje = "Tienes $edad años";
        } else {
            $mensaje = "Por favor, introduce una edad válida.";
        }
    }
    ?>

    <form method="post" action="">
        <label for="edad">Ingresa tu edad:</label>
        <input type="number" id="edad" name="edad" min="0" required>
        <button type="submit">Enviar</button>
    </form>

    <?php
    if ($mensaje != "") {
        echo "<p>$mensaje</p>";
    }
    ?>
</body>
</html>