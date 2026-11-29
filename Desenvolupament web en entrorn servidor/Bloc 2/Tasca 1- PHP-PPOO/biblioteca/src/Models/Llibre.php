<?php
namespace App\Models;

use App\Interfaces\Reservable;
use App\Traits\GestioReserves;

// Llibre: material reservable amb nombre de pàgines
class Llibre extends Material implements Reservable
{
    use GestioReserves;

    private int $numeroPagines;

    public function __construct(
        int $id, string $titol, string $autor, int $anyPublicacio,
        int $numeroPagines
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroPagines($numeroPagines);
    }

    public function calcularMulta(int $diesRetard): float
    {
        return $diesRetard * 0.50;
    }

    public function getTipus(): string
    {
        return 'Llibre';
    }

    public function getNumeroPagines(): int
    {
        return $this->numeroPagines;
    }

    public function setNumeroPagines(int $pagines): void
    {
        if ($pagines <= 0) {
            throw new \InvalidArgumentException("El nombre de pàgines ha de ser més gran que 0");
        }
        $this->numeroPagines = $pagines;
    }
}
