<?php

namespace POO\Ej12;

class Empleado extends Trabajador
{
    private $horasTrabajadas;
    private $precioPorHora;
    public function __construct($nombre, $apellido, $edad, $horasTrabajadas, $precioPorHora)
    {
        parent::__construct($nombre, $apellido, $edad);
        $this->horasTrabajadas = $horasTrabajadas;
        $this->horasTrabajadas = $precioPorHora;
    }
    public function __toString(){
        $telfs = parent::__toString();
        $impuestos = "";
        if($this->debePagarImpuestos()) $impuestos = "Debe pagar impuestos.";
        else $impuestos = "No debe pagar impuestos";
        return "<p>Nombre: {$this->getNombre()} | Apellido {$this->getApellido()} |Debe pagar impuesto: {$impuestos}</p><br>Telefonos: {$telfs}";
    }
    public function calcularSueldo()
    {
        return $this->horasTrabajadas * $this->precioPorHora;
    }

    public function debePagarImpuestos()
    {
        if (Trabajador::$sueldo > $this->calcularSueldo()) return true;
        else return false;
    }
    public function getHorasTrabajadas()
    {
        return $this->horasTrabajadas;
    }
    public function setHorasTrabajadas($horasTrabajadas)
    {
        $this->horasTrabajadas = $horasTrabajadas;
    }
    public function getPrecioPorHora()
    {
        return $this->precioPorHora;
    }
    public function setPrecioPorHora($precioPorHora)
    {
        $this->precioPorHora = $precioPorHora;
    }
}
