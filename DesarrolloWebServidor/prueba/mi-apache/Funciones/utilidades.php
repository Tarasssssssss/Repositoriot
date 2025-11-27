<?php
/*function duplicar($a){
    $a = 2 * $a;
    return $a;
}
$numero = 5;
$numero = duplicar($numero);
echo $numero;
echo "<br>";

function suma_cinco(&$valor) {
$valor += 5;

}
$num = 2;
suma_cinco($num);
echo $num;

echo "<br>";

function prueba($salto, $ancho = 50){
    return $ancho * $salto;
}
echo prueba(50, 3);*/
// Esta funcion recorre un  array e imprime sus elementos en una lista
function imprimir_array($a){
    echo "<ul>";
    foreach($a as $valor){
        echo "<li>$valor</li>";

    }
    echo "</ul>";
}

function crearFrase(...$palabras) {
    $frase = "";
    foreach($palabras as $p){
        $frase = $frase . " " . $p;
    }
    echo $frase;
    
    $frase2 = implode(" " . $palabras);
    echo $frase2;
}

