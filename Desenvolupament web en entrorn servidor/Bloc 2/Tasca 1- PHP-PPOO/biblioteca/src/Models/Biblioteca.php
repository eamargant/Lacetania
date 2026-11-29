<?php
namespace App\Models;

use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Interfaces\Reservable;

// Gestiona els materials, usuaris, préstecs i reserves de la biblioteca
class Biblioteca
{
    private array $materials = [];
    private array $usuaris = [];
    private array $prestecs = [];

    public function __construct(private string $nom) {}

    // Materials

    public function afegirMaterial(Material $material): void
    {
        $this->materials[$material->getId()] = $material;
    }

    public function eliminarMaterial(int $id): bool
    {
        if (!isset($this->materials[$id])) {
            return false;
        }
        unset($this->materials[$id]);
        return true;
    }

    public function cercarPerId(int $id): ?Material
    {
        return $this->materials[$id] ?? null;
    }

    public function cercarPerTitol(string $titol): array
    {
        return $this->filtrar(fn(Material $m) => stripos($m->getTitol(), $titol) !== false);
    }

    public function cercarPerAutor(string $autor): array
    {
        return $this->filtrar(fn(Material $m) => stripos($m->getAutor(), $autor) !== false);
    }

    // Llistats

    public function llistarDisponibles(): array
    {
        return $this->filtrar(fn(Material $m) => $m->isDisponible());
    }

    public function llistarPrestats(): array
    {
        return $this->filtrar(fn(Material $m) => !$m->isDisponible());
    }

    public function llistarPerTipus(string $tipus): array
    {
        return $this->filtrar(fn(Material $m) => $m->getTipus() === $tipus);
    }

    public function llistarReserves(): array
    {
        return $this->filtrar(fn(Material $m) => $m instanceof Reservable && $m->estaReservat());
    }

    public function llistarPrestecsActius(): array
    {
        return array_values(array_filter($this->prestecs, fn(Prestec $p) => $p->estaActiu()));
    }

    public function llistarPrestecsUsuari(int $usuariId): array
    {
        return array_values(array_filter($this->prestecs, fn(Prestec $p) => $p->getUsuari()->id === $usuariId));
    }

    private function filtrar(callable $condicio): array
    {
        return array_values(array_filter($this->materials, $condicio));
    }

    // Usuaris

    public function afegirUsuari(Usuari $usuari): void
    {
        $this->usuaris[$usuari->id] = $usuari;
    }

    // Si rep un int busca per ID, si rep un string busca per nom
    public function cercarUsuari(int|string $identificador): ?Usuari
    {
        if (is_int($identificador)) {
            return $this->usuaris[$identificador] ?? null;
        }
        foreach ($this->usuaris as $usuari) {
            if (strcasecmp($usuari->nom, $identificador) === 0) {
                return $usuari;
            }
        }
        return null;
    }

    // Préstecs i reserves

    public function prestarMaterial(int $materialId, int $usuariId, ?\DateTime $dataPrestec = null): Prestec
    {
        $material = $this->obtenirMaterial($materialId);
        $usuari = $this->obtenirUsuari($usuariId);

        if (!$material->isDisponible()) {
            throw new MaterialNoDisponibleException($materialId, "El material ja està prestat");
        }

        if ($material instanceof Reservable && $material->estaReservat()) {
            if ($material->getUsuariReserva() !== $usuari->nom) {
                throw new MaterialNoDisponibleException($materialId, "Està reservat per {$material->getUsuariReserva()}");
            }
            $material->cancelarReserva();
        }

        $material->prestar();
        $prestec = new Prestec($material, $usuari, 14, $dataPrestec);
        $this->prestecs[] = $prestec;
        $usuari->afegirPrestec($material);
        $usuari->afegirNotificacio("Préstec realitzat: {$material->getTitol()}");

        return $prestec;
    }

    public function retornarMaterial(int $materialId): float
    {
        $material = $this->obtenirMaterial($materialId);

        foreach ($this->prestecs as $prestec) {
            if ($prestec->estaActiu() && $prestec->getMaterial()->getId() === $materialId) {
                $prestec->retornar();
                $material->retornar();
                $prestec->getUsuari()->eliminarPrestec($materialId);
                return $prestec->calcularMulta();
            }
        }

        throw new MaterialNoPrestatException("El material amb ID $materialId no està prestat");
    }

    public function reservarMaterial(int $materialId, int $usuariId): bool
    {
        $material = $this->obtenirMaterial($materialId);
        $usuari = $this->obtenirUsuari($usuariId);

        if (!$material instanceof Reservable) {
            throw new MaterialNoDisponibleException($materialId, "Les revistes no es poden reservar");
        }
        if (!$material->reservar($usuari->nom)) {
            throw new MaterialNoDisponibleException($materialId, "Ja està reservat per {$material->getUsuariReserva()}");
        }
        return true;
    }

    private function obtenirMaterial(int $id): Material
    {
        return $this->cercarPerId($id)
            ?? throw new MaterialNoTrobatException("No existeix cap material amb ID $id");
    }

    private function obtenirUsuari(int $id): Usuari
    {
        return $this->cercarUsuari($id)
            ?? throw new UsuariNoTrobatException("No existeix cap usuari amb ID $id");
    }

    public function __call(string $metode, array $arguments): mixed
    {
        return match ($metode) {
            'getLlibres' => $this->llistarPerTipus('Llibre'),
            'getRevistes' => $this->llistarPerTipus('Revista'),
            'getDVDs' => $this->llistarPerTipus('DVD'),
            'getMaterials' => array_values($this->materials),
            'getUsuaris' => array_values($this->usuaris),
            'getNom' => $this->nom,
            default => throw new \BadMethodCallException("El mètode $metode() no existeix"),
        };
    }

    public function obtenirEstadistiques(): array
    {
        $perTipus = ['Llibre' => 0, 'Revista' => 0, 'DVD' => 0];
        foreach ($this->materials as $material) {
            $perTipus[$material->getTipus()]++;
        }

        $multes = 0;
        foreach ($this->llistarPrestecsActius() as $prestec) {
            $multes += $prestec->calcularMulta();
        }

        return [
            'total' => count($this->materials),
            'disponibles' => count($this->llistarDisponibles()),
            'prestats' => count($this->llistarPrestats()),
            'reservats' => count($this->llistarReserves()),
            'perTipus' => $perTipus,
            'multesPendents' => $multes,
        ];
    }
}
