<?php

class Clave
{
    public const COLORES = [
        'rojo' => ['nombre' => 'Rojo', 'hex' => '#dc2626'],
        'azul' => ['nombre' => 'Azul', 'hex' => '#2563eb'],
        'verde' => ['nombre' => 'Verde', 'hex' => '#16a34a'],
        'amarillo' => ['nombre' => 'Amarillo', 'hex' => '#eab308'],
        'morado' => ['nombre' => 'Morado', 'hex' => '#9333ea'],
        'naranja' => ['nombre' => 'Naranja', 'hex' => '#ea580c'],
    ];

    private array $colores;

    public function __construct(?array $colores = null)
    {
        if ($colores === null) {
            $coloresDisponibles = array_keys(self::COLORES);
            $colores = [];

            for ($i = 0; $i < 4; $i++) {
                $numero = random_int(0, count($coloresDisponibles) - 1);
                $colores[] = $coloresDisponibles[$numero];
            }
        }

        if (count($colores) !== 4) {
            throw new InvalidArgumentException('Debes elegir exactamente cuatro colores.');
        }

        foreach ($colores as $color) {
            if (!is_string($color) || !array_key_exists($color, self::COLORES)) {
                throw new InvalidArgumentException('La combinación contiene un color no válido.');
            }
        }

        $this->colores = array_values($colores);
    }

    public function getColores(): array
    {
        return $this->colores;
    }
}