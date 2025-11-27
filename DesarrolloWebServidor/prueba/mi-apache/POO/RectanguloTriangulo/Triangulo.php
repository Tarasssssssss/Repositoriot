<?php
namespace POO\RectanguloTriangulo;
require_once "Figura.php";

class Triangulo implements Figura {
    private $base;
    private $altura;

    public function __construct($base, $altura) {
        $this->base = $base;
        $this->altura = $altura;
    }

    public function area() {
        return ($this->base * $this->altura) / 2;
    }

    public function perimetro() {
        // Triángulo equilátero como ejemplo
        return 3 * $this->base;
    }
}
?>