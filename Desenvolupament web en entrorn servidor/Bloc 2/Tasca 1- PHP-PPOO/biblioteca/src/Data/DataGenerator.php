<?php
namespace App\Data;

use App\Models\Biblioteca;
use App\Models\DVD;
use App\Models\Llibre;
use App\Models\Revista;
use App\Models\Usuari;

// Crea una biblioteca amb dades inicials de prova
class DataGenerator
{
    public static function crear(): Biblioteca
    {
        $biblioteca = new Biblioteca('Biblioteca Lacetània');

        $biblioteca->afegirMaterial(new Llibre(1, 'El nom de la rosa', 'Umberto Eco', 1980, 512));
        $biblioteca->afegirMaterial(new Llibre(2, 'Cien años de soledad', 'Gabriel García Márquez', 1967, 471));
        $biblioteca->afegirMaterial(new Llibre(3, '1984', 'George Orwell', 1949, 328));
        $biblioteca->afegirMaterial(new Llibre(4, 'Mecanoscrit del segon origen', 'Manuel de Pedrolo', 1974, 192));

        $biblioteca->afegirMaterial(new Revista(5, 'National Geographic', 'National Geographic Society', 2024, 245));
        $biblioteca->afegirMaterial(new Revista(6, 'Sàpiens', 'Sàpiens Publicacions', 2024, 260));
        $biblioteca->afegirMaterial(new Revista(7, 'Muy Interesante', 'Zinet Media', 2023, 512));

        $biblioteca->afegirMaterial(new DVD(8, 'El Padrino', 'Francis Ford Coppola', 1972, 175));
        $biblioteca->afegirMaterial(new DVD(9, 'Pa negre', 'Agustí Villaronga', 2010, 108));
        $biblioteca->afegirMaterial(new DVD(10, 'Interstellar', 'Christopher Nolan', 2014, 169));

        $biblioteca->afegirUsuari(new Usuari(1, 'Anna Puig', 'anna@mail.com'));
        $biblioteca->afegirUsuari(new Usuari(2, 'Marc Soler', 'marc@mail.com'));
        $biblioteca->afegirUsuari(new Usuari(3, 'Laia Vidal', 'laia@mail.com'));
        $biblioteca->afegirUsuari(new Usuari(4, 'Pau Ferrer', 'pau@mail.com'));

        // Préstec vençut: fa 30 dies i el límit és de 14
        $biblioteca->prestarMaterial(3, 2, new \DateTime('-30 days'));
        $biblioteca->prestarMaterial(8, 3);

        $biblioteca->reservarMaterial(10, 4);

        return $biblioteca;
    }
}
