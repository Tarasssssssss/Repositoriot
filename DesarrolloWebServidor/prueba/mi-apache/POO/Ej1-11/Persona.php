<?php
namespace POO\Ej1_11;
abstract class Persona
{
    private $nombre;
    private $apellido;
    private $edad;
    public function __construct($apellido, $nombre, $edad)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->edad = $edad;
    }
/*     public function __toString(){
        return "Nombre y apellidos: {$this->getNombreCompleto()} | Edad: {$this->edad}";
    } */
    abstract public function __toString();

    public static function toHtml(Persona $p)
    {
        $html_1 = $p->getNombreCompleto();
        return $html_1;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getApellido()
    {
        return $this->apellido;
    }

    public function setApellido($apellido)
    {
        $this->apellido = $apellido;
    }

    public function getNombreCompleto()
    {
        return $this->nombre . " " . $this->apellido;
    }
    public function getedad()
    {
        return $this->edad;
    }

    public function setedad($edad)
    {
        $this->edad = $edad;
    }
}
