<?php
// Nombre de la cookie para el contador de visitas
$cookie_name = "contador_visitas";
$cookie_value = 0; // Valor por defecto si es la primera vez

// Comprobar si la cookie existe
if (isset($_COOKIE[$cookie_name])) {
    // Si existe, incrementar el valor
    $cookie_value = $_COOKIE[$cookie_name] + 1;
}

// Actualizar la cookie (durará 1 año)
setcookie($cookie_name, $cookie_value, time() + (365 * 24 * 60 * 60));

// Mostrar el número de visitas
if ($cookie_value == 1) {
    echo "Bienvenido por primera vez a nuestra página.";
} else {
    echo "Has visitado esta página " . $cookie_value . " veces.";
}
?>