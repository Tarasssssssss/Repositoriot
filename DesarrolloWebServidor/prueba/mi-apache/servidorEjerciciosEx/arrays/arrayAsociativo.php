<?php
$array = [
    "ana" => "35",
    "Juan" => "25",
    "Raul" => "28",
    "Pepe" => "54"
];
print "De forma ascendente ordenado por valor: ";
asort($array);
print_r($array);
print"<br>De forma descendente ordenado por valor: ";
arsort($array);
print_r($array);
print"<br>De forma ascendente ordenado por clave: ";
ksort($array);
print_r($array);
print"<br>De forma descendente ordenado por clave: ";
krsort($array);
print_r($array);