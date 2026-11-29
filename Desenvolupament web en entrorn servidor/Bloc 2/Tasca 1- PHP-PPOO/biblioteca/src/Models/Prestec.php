<?php
namespace App\Models;

// Préstec d'un material a un usuari, amb càlcul de retard i multa
class Prestec
{
    private \DateTime $dataPrestec;
    private ?\DateTime $dataRetorn = null;

    public function __construct(
        private Material $material,
        private Usuari $usuari,
        private int $diesLimitPrestec = 14,
        ?\DateTime $dataPrestec = null
    ) {
        $this->dataPrestec = $dataPrestec ?? new \DateTime();
    }

    public function retornar(): void
    {
        $this->dataRetorn = new \DateTime();
    }

    public function estaActiu(): bool
    {
        return $this->dataRetorn === null;
    }

    public function getDataLimit(): \DateTime
    {
        return (clone $this->dataPrestec)->modify("+{$this->diesLimitPrestec} days");
    }

    public function calcularDiesRetard(): int
    {
        $fi = $this->dataRetorn ?? new \DateTime();
        $limit = $this->getDataLimit();
        return $fi > $limit ? $limit->diff($fi)->days : 0;
    }

    public function calcularMulta(): float
    {
        return $this->material->calcularMulta($this->calcularDiesRetard());
    }

    public function estaVencut(): bool
    {
        return $this->calcularDiesRetard() > 0;
    }

    public function getDiesPendents(): int
    {
        $diff = (new \DateTime())->diff($this->getDataLimit());
        return $diff->invert ? -$diff->days : $diff->days;
    }

    public function getMaterial(): Material
    {
        return $this->material;
    }

    public function getUsuari(): Usuari
    {
        return $this->usuari;
    }

    public function getDataPrestec(): \DateTime
    {
        return $this->dataPrestec;
    }

    public function getDataRetorn(): ?\DateTime
    {
        return $this->dataRetorn;
    }

    public function getDiesLimitPrestec(): int
    {
        return $this->diesLimitPrestec;
    }
}
