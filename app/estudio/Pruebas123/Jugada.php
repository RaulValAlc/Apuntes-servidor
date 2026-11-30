<?php

require_once __DIR__ . '/Clave.php';

class Jugada
{
    private array $colores;
    private int $exactas = 0;
    private int $descolocadas = 0;

    public function __construct(array $colores)
    {
        if (count($colores) !== 4) {
            throw new InvalidArgumentException('Debes elegir exactamente cuatro colores.');
        }

        foreach ($colores as $color) {
            if (!is_string($color) || !array_key_exists($color, Clave::COLORES)) {
                throw new InvalidArgumentException('La combinación contiene un color no válido.');
            }
        }

        $this->colores = array_values($colores);
    }

    public function compararCon(Clave $clave): void
    {
        $coloresClave = $clave->getColores();
        $posicionesUsadasEnClave = [false, false, false, false];
        $posicionesUsadasEnJugada = [false, false, false, false];

        for ($i = 0; $i < 4; $i++) {
            if ($this->colores[$i] === $coloresClave[$i]) {
                $this->exactas++;
                $posicionesUsadasEnClave[$i] = true;
                $posicionesUsadasEnJugada[$i] = true;
            }
        }

        for ($i = 0; $i < 4; $i++) {
            if ($posicionesUsadasEnJugada[$i]) {
                continue;
            }

            for ($j = 0; $j < 4; $j++) {
                if (!$posicionesUsadasEnClave[$j] && $this->colores[$i] === $coloresClave[$j]) {
                    $this->descolocadas++;
                    $posicionesUsadasEnClave[$j] = true;
                    break;
                }
            }
        }
    }

    public function getColores(): array
    {
        return $this->colores;
    }

    public function getExactas(): int
    {
        return $this->exactas;
    }

    public function getDescolocadas(): int
    {
        return $this->descolocadas;
    }
}