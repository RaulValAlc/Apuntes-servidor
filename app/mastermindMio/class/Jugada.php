<?php

class Jugada
{
    private $clave;
    private $aciertos;
    private $movidas;

    public function __construct($clave, $array){
        $this->clave = $clave;
        $this->aciertos = $array[0];
        $this->movidas = $array[1];
    }
    public function getClave() : string {
        return $this->clave->__toString();
    }

    public function getAciertos() : int {
        return $this->aciertos;
    }
    public function getMovidas() : int {
        return $this->movidas;
    }
}