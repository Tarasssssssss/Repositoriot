<?php
function suma_cinco(&$valor) {
$valor += 5;
}
$num = 2;
suma_cinco($num);
echo $num;
?>
