<?php
// Establecer la cookie
setcookie("nombre_usuario", "Juan", time() + 60, "/");
echo "Cookie 'nombre_usuario' establecida.";
?>