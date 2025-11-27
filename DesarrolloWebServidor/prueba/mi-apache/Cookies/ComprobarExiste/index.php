<?php
// Intentar establecer una cookie de prueba
setcookie("test_cookie", "1", time() + 60, "/");

// Comprobar si la cookie está en el array $_COOKIE
if (isset($_COOKIE["test_cookie"])) {
    echo "Las cookies están habilitadas.";
} else {
    echo "Las cookies están deshabilitadas.";
}
?>