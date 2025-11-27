<?php
// Cerrar sesión si se presiona el botón
if(isset($_POST["logout"])) {
    setcookie("login", "", time() - 3600);
    header("Location: index.html"); // Volver al formulario
    exit;
}

// Guardar cookie si se envía el nombre
if(isset($_POST["nombre"])) {
    $nombre = $_POST["nombre"];
    setcookie("login", $nombre, time() + 1800); // 30 minutos
    header("Location: index.php"); // Redirigir para refrescar la cookie
    exit;
}

// Mostrar bienvenida si la cookie existe
if(isset($_COOKIE["login"])) {
    $nombre = $_COOKIE["login"];
    echo "<h2>Bienvenido $nombre</h2>";
    echo '<form method="post">
            <input type="submit" name="logout" value="Cerrar sesión">
          </form>';
} else {
    // Redirigir al formulario HTML si no hay cookie
    header("Location: index.html");
    exit;
}
?>