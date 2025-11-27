<?php
$secciones = ['inicio','noticias','contacto'];

if(isset($_GET['seccion']) && in_array($_GET['seccion'],$secciones)) {
    $sec = $_GET['seccion'];
    $cookieName = "visitas_$sec";
    $visitas = isset($_COOKIE[$cookieName])?$_COOKIE[$cookieName]+1:1;
    setcookie($cookieName,$visitas,time()+7*24*3600);
}

echo "<h2>Resumen de visitas</h2>";
$total = 0;
foreach($secciones as $sec) {
    $visitas = isset($_COOKIE["visitas_$sec"])?$_COOKIE["visitas_$sec"]:0;
    echo ucfirst($sec).": $visitas visitas<br>";
    $total += $visitas;
}
echo "<strong>Total visitas: $total</strong><br>";
echo '<a href="secciones.html">Volver a secciones</a>';
?>