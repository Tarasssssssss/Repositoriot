<?php
namespace POO\Vehiculos;

require_once "Vehiculo.php";

class Moto extends Vehiculo {
    public function acelerar() {
        $this->velocidad += 30;
    }

    public function frenar() {
        $this->velocidad = max(0, $this->velocidad - 15);
    }
}
?>