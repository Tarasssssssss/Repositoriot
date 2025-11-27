<?php
namespace POO\Ej1_11;
require_once "Empleados.php";

$empleado = new Empleados("Raúl","Barbas Bernardez",28,12000);
$empleado->anadirTelfs(627158335);
$empleado->anadirTelfs(667758905);
print Empleados::toHTML($empleado); //Creo una funcion estatica y le paso el objeto Empleado para poder imprimir los atributos de ese objeto.
print $empleado;