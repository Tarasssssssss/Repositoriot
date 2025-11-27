<?php
namespace POO\Figuras;

require_once "Figura.php";

class Cuadrado implements Figura {
    private $lado;

    public function __construct($lado) {
        $this->lado = $lado;
    }

    public function area() {
        return $this->lado * $this->lado;
    }

    public function perimetro() {
        return $this->lado * 4;
    }
}
?>