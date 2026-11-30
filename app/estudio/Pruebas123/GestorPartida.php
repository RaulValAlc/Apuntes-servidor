<?php

require_once __DIR__ . '/Clave.php';
require_once __DIR__ . '/Jugada.php';

class GestorPartida
{
    public const MAX_INTENTOS = 10;

    private Clave $clave;
    private array $jugadas = [];
    private bool $ganado = false;

    public function __construct(?array $coloresClave = null)
    {
        $this->clave = new Clave($coloresClave);
    }

    public function jugar(array $colores): Jugada
    {
        if ($this->haTerminado()) {
            throw new InvalidArgumentException('La partida ha terminado. Inicia una nueva partida.');
        }

        $jugada = new Jugada($colores);
        $jugada->compararCon($this->clave);
        $this->jugadas[] = $jugada;

        if ($jugada->getExactas() === 4) {
            $this->ganado = true;
        }

        return $jugada;
    }

    public function getJugadas(): array
    {
        return $this->jugadas;
    }

    public function getIntentosRestantes(): int
    {
        return self::MAX_INTENTOS - count($this->jugadas);
    }

    public function haTerminado(): bool
    {
        return $this->ganado || count($this->jugadas) >= self::MAX_INTENTOS;
    }

    public function haGanado(): bool
    {
        return $this->ganado;
    }

    public function getClave(): Clave
    {
        return $this->clave;
    }
}