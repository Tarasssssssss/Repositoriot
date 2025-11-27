<?php

Class MohoParasitico extends MohoGalactico {
    public function mutar(){
        return "El moho {$this->getNombre()} ha mutado y ahora es parasítico";
    }
}