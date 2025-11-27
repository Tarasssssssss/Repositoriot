<?php

setcookie("usuario", "Juanito", time() + 60);
if(isset($_COOKIE["usuario"])){
    echo "Hola" . $_COOKIE["usuario"];
}else{
    echo "La cookie no esta establecida";
}