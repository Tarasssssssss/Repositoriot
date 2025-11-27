<?php
// Verificar si la cookie existe y mostrarla
if (isset($_COOKIE["nombre_usuario"])) {
    echo "El nombre de usuario es: " . $_COOKIE["nombre_usuario"];
} else {
    echo "La cookie 'nombre_usuario' no está establecida.";
}
?>