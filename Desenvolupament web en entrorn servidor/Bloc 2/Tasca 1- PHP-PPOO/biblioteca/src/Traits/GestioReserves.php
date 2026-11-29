<?php
namespace App\Traits;

// Codi de reserves compartit per Llibre i DVD 
trait GestioReserves
{
    private ?string $usuariReserva = null;

    public function reservar(string $nomUsuari): bool
    {
        if ($this->usuariReserva !== null) {
            return false;
        }
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio('reservat', $nomUsuari);
        return true;
    }

    public function cancelarReserva(): bool
    {
        if ($this->usuariReserva === null) {
            return false;
        }
        $this->registrarAccio('reserva_cancel·lada', $this->usuariReserva);
        $this->usuariReserva = null;
        return true;
    }

    public function estaReservat(): bool
    {
        return $this->usuariReserva !== null;
    }

    public function getUsuariReserva(): ?string
    {
        return $this->usuariReserva;
    }
}
