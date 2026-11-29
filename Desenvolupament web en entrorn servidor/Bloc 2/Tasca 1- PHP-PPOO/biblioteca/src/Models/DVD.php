<?php
namespace App\Models;

use App\Interfaces\Reservable;
use App\Traits\GestioReserves;

// DVD: material reservable amb durada en minuts
class DVD extends Material implements Reservable
{
    use GestioReserves;

    private int $duracio;

    public function __construct(
        int $id, string $titol, string $autor, int $anyPublicacio,
        int $duracio
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setDuracio($duracio);
    }

    public function calcularMulta(int $diesRetard): float
    {
        return $diesRetard * 1.00;
    }

    public function getTipus(): string
    {
        return 'DVD';
    }

    public function getDuracio(): int
    {
        return $this->duracio;
    }

    public function setDuracio(int $minuts): void
    {
        if ($minuts <= 0) {
            throw new \InvalidArgumentException("La durada ha de ser més gran que 0");
        }
        $this->duracio = $minuts;
    }

    public function getDuracioFormatada(): string
    {
        return intdiv($this->duracio, 60) . 'h ' . ($this->duracio % 60) . 'min';
    }
}
