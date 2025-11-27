<?php
$nombre = "visitas";

// Inicializar o actualizar contador
if(isset($_COOKIE[$nombre])) {
    $visitas = $_COOKIE[$nombre] + 1;
    setcookie($nombre, $visitas, time() + 3600*24*30); // Cookie válida por 30 días
    echo "Número de visitas: $visitas";
} else {
    $visitas = 1;
    setcookie($nombre, $visitas, time() + 3600*24*30);
    echo "Bienvenido! Esta es tu primera visita.";
}

// Reiniciar contador si se hace clic en el botón
if(isset($_POST['reiniciar'])) {
    setcookie($nombre, 0, time() - 3600); // eliminar cookie
    echo "<br>Contador reiniciado.";
}
