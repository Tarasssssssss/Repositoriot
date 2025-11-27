<?php
$arrayRandom = [];
for ($i=0; $i < 10; $i++) {
    $random = rand(1,30);

    $arrayRandom [] = $random;
}
$sum = array_sum($arrayRandom);
$count = count($arrayRandom);
$media = $sum / $count;
print "La media del array es $media.<br>";
print_r($arrayRandom);

