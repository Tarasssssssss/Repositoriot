<?php

namespace POO\Ej12;

class Gerente extends Trabajador
{
    private $salario;

    public function __construct($nombre, $apellido, $edad, $salario)
    {
        parent::__construct($nombre, $apellido, $edad);
        $this->salario = $salario;
    }
    public function __toString()
    {
        $telfs = parent::__toString();
        $impuestos = "";
        if ($this->debePagarImpuestos()) $impuestos = "Debe pagar impuestos.";
        else $impuestos = "No debe pagar impuestos";
        return "<p>Nombre: {$this->getNombre()} | Apellido {$this->getApellido()} | Debe pagar impuesto: {$impuestos}</p><br>Telefonos: {$telfs}";
    }
    public function calcularSueldo()
    {
        return $this->salario + $this->salario * $this->getedad() / 100;
    }

    public function debePagarImpuestos()
    {
        if (Trabajador::$sueldo > $this->calcularSueldo()) return true;
        else return false;
    }
}
