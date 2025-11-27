<?php
namespace POO\Ej1_11;
require_once "Persona.php";
class Empleados extends Persona
{
    private $sueldo;
    private $telfs = [];
    const SUELDO_TOPE = 3333;
    private static $sueldoTope = 3333;

    public function __construct($nombre, $apellido, $edad, $sueldo = 1000)
    {
        parent::__construct($nombre, $apellido, $edad);
        $this->sueldo = $sueldo;
    }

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

    /*     public function debePagarImpuestos(){
        if($this->sueldo> self::SUELDO_TOPE) return true;
        else return false;
    } */
    public function debePagarImpuestos()
    {
        if ($this->sueldoTope > $this->sueldo && $this->getEdad() > 21) return true;
        else return false;
    }

    public function getSueldoTope()
    {
        $this->sueldoTope;
    }

    public function setSueldoTope($sueldoTope)
    {
        $this->sueldoTope = $sueldoTope;
    }

    public static function toHTML($p)
    {
        if ($p instanceof Empleados)
            $nombreCompleto = parent::toHtml($p); //Importamos la funcion estatica del padre, para añadirlo al del hijo.
        $numTelfs = "<ul>";
        foreach ($p->telfs as $telf) {
            $numTelfs .= "<li>$telf</li>";
        }
        $numTelfs .= "</ul>";
        return "<p>Nombre y apellidos: {$nombreCompleto} | Sueldo: {$p->getSueldo()}</p><br>Telefonos: $numTelfs";
    }

    /*     public function __toString(){
        $nombreEdad = parent::__toString();
                $numTelfs = "<ul>";
        foreach ($this->telfs as $telf) {
            $numTelfs .= "<li>$telf</li>";
        }
        $numTelfs .= "</ul>";
        return "<p>Nombre y apellidos: {$nombreEdad} | Sueldo: {$this->getSueldo()}</p><br>Telefonos: $numTelfs";
    } */

    public function __toString()
    {
        $numTelfs = "<ul>";
        foreach ($this->telfs as $telf) {
            $numTelfs .= "<li>$telf</li>";
        }
        $numTelfs .= "</ul>";
        return "Nombre y apellidos: {$this->getNombreCompleto()} | Edad: {$this->getedad()} | Sueldo: {$this->sueldo}</p><br>Telefonos: $numTelfs";
    }

    public function getSueldo()
    {
        return $this->sueldo;
    }

    public function setSueldo($sueldo)
    {
        $this->sueldo = $sueldo;
    }
}
