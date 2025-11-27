<?php
// Establecer la cookie "usuario" con valor "Hermenegildo" y duración de 5 minutos
$nombre = "usuario";
$valor = "Hermenegildo";
$expira = time() + 300; // 300 segundos = 5 minutos
setcookie($nombre, $valor, $expira);

// Comprobar si la cookie ya está definida
if(isset($_COOKIE[$nombre])) {
    echo "¡Bienvenido, " . $_COOKIE[$nombre] . "!";
} else {
    echo "La cookie aún no está definida.";
}