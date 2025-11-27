<?php
$arrayRandom = [];
for ($i=0; $i < 10; $i++) {
    $random = rand(1,30);

    $arrayRandom [] = $random;
}
print max($arrayRandom)."<br>";
print_r($arrayRandom);