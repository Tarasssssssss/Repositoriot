<?php
function tablaMultiplicar($inicio, $fin) {
    for ($i=$inicio; $i <= $fin; $i++) { 
        for ($j=1; $j <= 10; $j++) { 
            print "$i x $j = ".$i*$j."<br>";
        }
        print "<br>";
    }
}

$inicio = 2;
$fin = 6;

print "<h1>TABLAS DE MULTIPLICAR ENTRE $inicio Y $fin.</h1>";
tablaMultiplicar($inicio, $fin);