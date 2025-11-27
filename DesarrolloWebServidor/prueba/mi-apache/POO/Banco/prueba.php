<?php

require_once "Persona.php";
require_once "Empleado1.php";

$empleado = new Empleado1("Juan", "Pérez", 3000, [5555, 6666]);

echo Empleado1::toHtml($empleado);
