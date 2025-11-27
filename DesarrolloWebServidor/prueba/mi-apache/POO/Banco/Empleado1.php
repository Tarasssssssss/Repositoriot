<?php

class Empleado1 extends Persona{
    private $salario;
    private $telefonos;

    private static $sueldoTope = 3333;

    public function _constructor($nombre, $ape, $sal, $tel){
        parent::setNombre($nombre, $ape);
        $this->salario = $sal;
        $this->telefonos = $tel;
    }

    public function get_salario(){
        return $this->salario;
    }
    public function set_salario($sal){
        $this->salario = $sal;
    }

    public function anadirTelfono($tel){
        $this->telefonos[] = $tel;
    }

    public function debePagarImpuestos(){
        return $this->salario > self::$sueldoTope;
    }

    public function vaciarTel(){
        $this->telefonos = [];
    }

    public function listarTelefonos(){
        return $this->telefonos;
    }

    public static function toHtml($empleado){
        $html1 = "";
        $html2 = "<p>" . $empleado->getNombreCompleto() . "</p><br><ul>";
        foreach ($empleado->telefonos as $tel) {
            $html2 .= $html2 . "<li>$tel</li>";
        }
        $html2 .= $html2 . "</ul>";
        return $html1 . $html2;
    }
}