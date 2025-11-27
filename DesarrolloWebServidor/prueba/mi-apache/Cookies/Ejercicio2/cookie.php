<?php
$nombre = "usuario";
$valor = "Hermenegildo";

// Comprobar si se ha hecho clic en el botón para borrar cookie
if(isset($_POST['borrar'])) {
    setcookie($nombre, "", time() - 3600); // eliminar cookie
    echo "La cookie se ha eliminado.";
} else {
    // Crear la cookie si no existe
    if(!isset($_COOKIE[$nombre])) {
        setcookie($nombre, $valor, time() + 300);
        echo "Cookie creada!";
    } else {
        echo "¡Bienvenido, " . $_COOKIE[$nombre] . "!";
    }
}

