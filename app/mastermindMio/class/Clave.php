<?php

class Clave
{
    private $clave;

    public function __construct(string|null $n1 = null, string|null $n2 = null, string|null $n3 = null, string|null $n4 = null)
    {
        if ($n1 == null || $n2 == null || $n3 == null || $n4 == null) {
            $this->generarClave();
        } else {
            $this->clave[0] = $n1;
            $this->clave[1] = $n2;
            $this->clave[2] = $n3;
            $this->clave[3] = $n4;
        }
    }

    public function generarClave(): void
    {
        $this->clave = [];
        $colores = ["azul", "rojo", "naranja", "verde", "violeta", "amarillo", "marron", "rosa"];
        while (count($this->clave) < 4) {
            $colorAleatorio = $colores[random_int(0, 7)];
            if (!in_array($colorAleatorio, $this->clave)) {
                $this->clave[] = $colorAleatorio;
            }
        }
    }

    public function getClave(): array
    {
        return $this->clave;
    }

    public function __toString(): string{
        $texto = "";
        for($i = 0; $i < 4; $i++){
            $texto .= ($i+1).": ".$this->clave[$i] ." ";
        }
        return $texto;
    }

}