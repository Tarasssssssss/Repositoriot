<?php
// Array asociativo inicial
$edades = array(
    "Antonio" => 31,
    "María" => 28,
    "Juan" => 29,
    "Pepe" => 27
);

echo "<h2>Array original</h2>";
print_r($edades);

// 1️⃣ Orden ascendente por valor
asort($edades);
echo "<h2>Orden ascendente por valor (asort)</h2>";
print_r($edades);

// 2️⃣ Orden ascendente por clave
ksort($edades);
echo "<h2>Orden ascendente por clave (ksort)</h2>";
print_r($edades);

// 3️⃣ Orden descendente por valor
arsort($edades);
echo "<h2>Orden descendente por valor (arsort)</h2>";
print_r($edades);

// 4️⃣ Orden descendente por clave
krsort($edades);
echo "<h2>Orden descendente por clave (krsort)</h2>";
print_r($edades);
?>