<?php 

/**Ejercicio7: Persona.php: En este ejercicio, crearemos una clase Persona que será la
clase padre de la clase Empleado. La clase Persona contendrá las propiedades nombre y
apellidos, mientras que la clase Empleado heredará de Persona y añadirá salario y
teléfonos (hay que reescribir la clase Empleados). */

class Persona{
    private $nombre;
    private $apellidos;

    public function getNombre() {
        return $this->nombre;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }
    public function getApellidos() {
        return $this->apellidos;
    }
    public function setApellidos($apellidos) {
        $this->apellidos = $apellidos;
    }

    public function getNombreCompleto() {
        return "{$this->nombre} {$this->apellidos}";
        //return $this->nombre . " - " . $this->apellidos;
    }

    public static function toHtml($persona) {
        $html_1="<p>". $persona -> getNombreCompleto() ."</p>";
        return $html_1;
    }
    
}