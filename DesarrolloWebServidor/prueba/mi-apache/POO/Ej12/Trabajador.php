<?php

namespace POO\Ej12;
require_once("Persona.php");
abstract class Trabajador extends Persona
{
    private $telfs = [];
    protected static $sueldo = 3333;
    public function __construct($nombre, $apellido, $edad)
    {
        parent::__construct($nombre, $apellido, $edad);
    }

    public function __toString(){
        $html="<ul>";
        foreach ($this->telfs as $telf) {
            $html.="<li>{$telf}</li>";
        }
        $html.="</ul>";
        return $html;
    }

    abstract public function calcularSueldo();

    abstract public function debePagarImpuestos();

    public function anadirTelfs($telf)
    {
        $this->telfs[] = $telf;
    }

    public function vaciarTelfs()
    {
        $this->telfs = [];
    }

    public function getTelfs()
    {
        $this->telfs;
    }

    public function setTelfs($telfs)
    {
        $this->telfs = $telfs;
    }
}
