<?php

class GestorJuego
{
    private $intentos;

    public function __construct()
    {
        $this->intentos = 15;
    }

    public function comprobarAciertos(Clave $cl1, Clave $cl2): array
    {
        $aciertos = [0, 0]; // [0] exactos, [1] movidos
        $arr1 = $cl1->getClave();
        $arr2 = $cl2->getClave();

        for ($i = 0; $i < 4; $i++) {
            if ($arr1[$i] === $arr2[$i]) {
                $aciertos[0]++;
            } elseif (in_array($arr2[$i], $arr1)) {
                $aciertos[1]++;
            }
        }
        if($aciertos[0] != 4){
            $this->intentos--;
        }
        return $aciertos;
    }

    public function getIntentos() : int {
        return $this->intentos;
    }

}