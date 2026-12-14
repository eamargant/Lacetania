<?php

declare(strict_types=1);

/**
 * Validator: centralitza tota la validació de dades de l'aplicació,
 * tant dels camps dels formularis com dels paràmetres de les rutes.
 */
class Validator
{
    public const NOM_MAX = 255;

    /**
     * Valida el nom d'una tasca (s'ha de passar ja amb trim()).
     *
     * @return string|null Missatge d'error o null si és vàlid.
     */
    public static function nom(string $nom): ?string
    {
        if ($nom === '') {
            return 'El nom de la tasca és obligatori.';
        }
        if (mb_strlen($nom, 'UTF-8') > self::NOM_MAX) {
            return 'El nom de la tasca no pot superar els ' . self::NOM_MAX . ' caràcters.';
        }
        return null;
    }

    /**
     * Valida un id que arriba per la ruta (sempre com a text).
     *
     * @return int|null L'id com a enter positiu, o null si no és vàlid.
     */
    public static function id(string $raw): ?int
    {
        if (!ctype_digit($raw) || strlen($raw) > 10) {
            return null;
        }
        $id = (int) $raw;
        return ($id > 0 && $id <= 2147483647) ? $id : null;
    }
}
