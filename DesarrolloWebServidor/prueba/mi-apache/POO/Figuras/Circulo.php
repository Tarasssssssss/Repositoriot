<?php
namespace POO\Figuras;

require_once "Figura.php";

class Circulo implements Figura {
    private $radio;

    public function __construct($radio) {
        $this->radio = $radio;
    }

    public function area() {
        return pi() * pow($this->radio, 2);
    }

    public function perimetro() {
        return 2 * pi() * $this->radio;
    }
}
?>