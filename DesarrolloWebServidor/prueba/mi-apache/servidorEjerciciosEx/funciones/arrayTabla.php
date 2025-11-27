<?php

function imprimirArray($array) {
    print "<table border='1px solid black'>";
    print "<caption>ARRAY</caption>";
    print "<thead>";
    print "<tr>";
    print "<th>POSICION</th>";
    print "<th>ELEMENTO</th>";
    print "</tr>";
    print "</thead>";
    print "<tbody>";
    for ($i=0; $i < count($array); $i++) { 
        print "<tr>";
        print "<td>$i</td>";
        print "<td>".$array[$i]."</td>";
        print "<tr>";
    }
    print "</tbody>";
}

$array = [10,27,38,43,52,64,57,78,89,180];

imprimirArray($array);