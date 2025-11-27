<?php
namespace POO\Vehiculos;

require_once "Vehiculo.php";

class Coche extends Vehiculo {
    public function acelerar() {
        $this->velocidad += 20;
    }

    public function frenar() {
        $this->velocidad = max(0, $this->velocidad - 10);
    }
}
?>