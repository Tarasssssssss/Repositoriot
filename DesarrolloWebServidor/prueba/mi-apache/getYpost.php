<?php
    if(isset($_GET["usuario"])){
        $nombre = trim($_GET["usuario"]);
        if(strlen(($nombre) > 0)){
            echo "Buenas...$nombre";
        }
    }else{
        echo "Quien eres";
    }

    if(isset($_GET["apellidos"])){
        $apellidos = htmlspecialchars($_GET["apellidos"]);
        echo " $apellidos";
    }
