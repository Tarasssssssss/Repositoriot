<?php
function tablaMultiplicar($num) {
    for ($i=1; $i <= 10; $i++) { 
        print "$num x $i = ".$num*$i."<br>";
    }
}

$num = 2;

print "<h1>TABLA DE MULTIPLICAR: $num.</h1><br>";
tablaMultiplicar($num);