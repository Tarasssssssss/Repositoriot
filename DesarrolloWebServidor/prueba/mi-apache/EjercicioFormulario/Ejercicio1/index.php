<?php
// Comprobamos si el formulario ha sido enviado
if (isset($_GET['nombre'])) {
    $nombre = htmlspecialchars($_GET['nombre']); // Evita inyección de código (XSS)
    echo "<h2>Has introducido: $nombre</h2>";
}
?>

<!-- Formulario HTML -->
<form method="get" action="">
    <label for="nombre">Introduce tu nombre:</label>
    <input type="text" id="nombre" name="nombre" required>
    <input type="submit" value="Enviar">
</form>