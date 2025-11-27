<?php
namespace POO\Vehiculos;

abstract class Vehiculo {
    protected $marca;
    protected $modelo;
    protected $velocidad = 0;

    public function __construct($marca, $modelo) {
        $this->marca = $marca;
        $this->modelo = $modelo;
    }

    abstract public function acelerar();
    abstract public function frenar();

    public function info() {
        return "{$this->marca} {$this->modelo} va a {$this->velocidad} km/h";
    }
}
?>