<?php
// Si se envió el formulario
if(isset($_POST["color"])) {
    $color = $_POST["color"];
    setcookie("color_favorito", $color, time() + 7 * 24 * 3600); // 7 días
    echo "Tu color favorito es: $color";
} elseif(isset($_COOKIE["color_favorito"])) {
    // Si la cookie ya existe
    echo "Tu color favorito es: " . $_COOKIE["color_favorito"];
} else {
    // Mostrar formulario
    echo '<form method="post">
            Selecciona tu color favorito:
            <input type="text" name="color">
            <input type="submit" value="Guardar">
          </form>';
}
?>