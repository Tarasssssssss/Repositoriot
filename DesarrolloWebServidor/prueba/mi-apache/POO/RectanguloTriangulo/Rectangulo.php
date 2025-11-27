<?php
namespace POO\RectanguloTriangulo;
require_once "Figura.php";

class Rectangulo implements Figura {
    private $base;
    private $altura;

    public function __construct($base, $altura) {
        $this->base = $base;
        $this->altura = $altura;
    }

    public function area() {
        return $this->base * $this->altura;
    }

    public function perimetro() {
        return 2 * ($this->base + $this->altura);
    }
}
?>