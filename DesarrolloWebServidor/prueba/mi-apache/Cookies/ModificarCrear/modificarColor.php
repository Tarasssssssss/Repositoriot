<?php
// Para modificar, se establece de nuevo con el nuevo valor
setcookie("preferencia_color", "rojo", time() + 3600, "/");
echo "Cookie 'preferencia_color' modificada a rojo.";
?>