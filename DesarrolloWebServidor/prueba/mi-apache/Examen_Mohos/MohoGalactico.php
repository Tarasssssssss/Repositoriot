<?php
namespace Examen_Mohos;

Class MohoGalactico{
    private $nombre
    private float.$luminosidad
    private int.$nivelToxicidad

    const MAX_TOXICIDAD=100;
    
    public function getNivelToxicidad(){
        return $this->nivelToxicidad;
    }
    public function getNivelToxicidad($getNivelToxicidad){
        $this->getNivelToxicidad = $getNivelToxicidad;
    }

    public function __construct($nombre, $luminosidad, $nivelToxicidad){
        $this->setNombre($nombre);
        $this->setLuminosidad($luminosidad);
        $this->setNivelToxicidad($nivelToxicidad);
    }

    public function brillar(){
        return "El moho {$this->getNombre()} brilla con una intensidad de {$this->getLuminosidad()} lúmenes";
    }
    
    public static function comprobarLuminosidad($valor){
        if($valor >= 0.1 && $valor <= 5000){
            return true;
        }else{
            return false;
        }
    }

    public function getLuminosidad(){
        return $this->luminosidad;
    }
    public function setLuminosidad($luminosidad){
        if(self::comprobarLuminosidad($luminosidad)){
            $this->luminosidad = $luminosidad;
        }else{
            $this->luminosidad = 0;
        }
    }
    
}