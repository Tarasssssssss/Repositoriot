<?php
namespace POO\Ej12;
require_once("Trabajador.php");
require_once("Empleado.php");

require_once("Gerente.php");

$empleado = new Empleado("Jesus", "Boixo", 25, 120, 12); 
$gerente = new Gerente("Raul", "Barbas Bernardez", 28, 12000); 
$empleado->anadirTelfs(640573704);
$gerente->anadirTelfs(627158335);
$empleado->debePagarImpuestos();
$gerente->debePagarImpuestos();
print $empleado;
print $gerente;