<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="checkbox.php" method="post">
        <input type="checkbox" name="opcion" value="18">
        <input type="checkbox" name="opcion" value="10">
        <input type="checkbox" name="opcion" value="9">
        <button type="submit">Enviar</button>
    </form>

    <?php
        // Verificar si se envió algo
        if (isset($_POST['opcion'])) {
            // Mostrar el valor recibido
            echo "Valor recibido: " . $_POST['opcion'];
        } else {
            echo "No se seleccionó ninguna opción.";
        }
    ?>
    
</body>
</html>