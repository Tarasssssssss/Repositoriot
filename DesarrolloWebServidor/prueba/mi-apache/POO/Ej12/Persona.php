<?php

namespace POO\Ej12;

class Persona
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

    public function getedad()
    {
        return $this->edad;
    }

    public function setedad($edad)
    {
        $this->edad = $edad;
    }
}
