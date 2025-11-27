<?php 

class Empleado extends Persona{
    const SUELDO_TOPE = 3333;
    private $salario;
    private $telefonos = [];

    public function getSalario(){
        return $this->salario;
    }
    public function setSalario($salario){
        $this->salario = $salario;
    }

    public function getTelefonos(){
        return $this->telefonos;
    }

    //metodos
    public function debePagarImpuestos(){
        if($this->salario >= self::SUELDO_TOPE) 
            return true; 
        else return false;
    }

    public function addTelefono($telefono){
        $this->telefonos[] = $telefono;
    }

    public function listarTelefonos(){
        $lista = "<ul>";
        if(count($this->telefonos)>0){
            foreach ($this->telefonos as $t) {
                $lista .= "<li>" . $t . "</li>";
            }
            return $lista .= "</ul>";
        }
        
    }
    public function vaciarTelefonos() {
        $this->numeroTelefono = [];
    }

    public static function toHtml($persona) {
        if($persona instanceof Empleado) {
            $html_1 = "";
            $html_1 .= $persona->getNombreCompleto(). "</p><br><ul>";
            $html_2 =  "";
            foreach ($persona-> telefonos as $t) {
            $html_2 .= "<li>". $t . "</li>";
            }
            $html_2 .= "</ul>"; 
            return $html_1.$html_2;
        }
        
    }

    

}