<?php
namespace Examen_Mohos;
require_once "MohoGalactico.php";

Class MohoTelepatico implements MohoGalactico{
    private int.$nivelTelepatia

    public function nivelTelepatia(){
            return $this->nivelToxicidad;
        }
    public function nivelTelepatia($getNivelToxicidad){
        $this->getNivelToxicidad = $getNivelToxicidad;
    }

    public function brillar(){
        return "El moho telepatico {$this->getNombre()} proyecta pensamientos luminosos con {$this->getLuminosidad()} lúmenes";
    }
}



