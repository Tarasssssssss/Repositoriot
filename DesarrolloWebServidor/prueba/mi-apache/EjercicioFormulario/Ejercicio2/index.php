<?php
// Comprobamos si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recogemos el valor enviado desde el formulario
    $nombre = htmlspecialchars($_POST['nombre']); // Protección contra código malicioso
    echo "<h2>Has introducido: $nombre</h2>";
}
?>

<!-- Formulario HTML -->
<form method="post" action="">
    <label for="nombre">Introduce tu nombre:</label>
    <input type="text" id="nombre" name="nombre" required>
    <input type="submit" value="Enviar">
</form>