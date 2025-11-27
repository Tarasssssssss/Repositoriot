<?php
// Eliminar la cookie estableciendo su fecha de expiración en el pasado
setcookie("preferencia_color", "", time() - 3600, "/");
echo "Cookie 'preferencia_color' eliminada.";
?>