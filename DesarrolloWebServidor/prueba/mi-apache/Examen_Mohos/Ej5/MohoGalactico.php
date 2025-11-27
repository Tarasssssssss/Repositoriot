<?php

namespace Examen_Mohos\Ej5;

abstract class MohoTelepatico extends MohoGalactico{
    private int $nivelTelepatia;

    public function getNivelTelepatia(){
        return $this->nivelTelepatia;
    }
    public function setNivelTelepatia($nivelTelepatia){
        $this->nivelTelepatia = $nivelTelepatia;
    }

    public function mutar(){
        return "El moho telepatico {$this->getNombre()} ha una frecuencia mental";
    }
}