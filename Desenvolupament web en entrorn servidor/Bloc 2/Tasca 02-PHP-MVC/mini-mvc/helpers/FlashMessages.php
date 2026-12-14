<?php

declare(strict_types=1);

/**
 * També guarda temporalment el valor que havia escrit l'usuari i els errors
 * de validació, per poder tornar-los a mostrar al formulari.
 */
class FlashMessages
{
    private const KEY     = '_flash';
    private const OLD_KEY = '_old';

    private const TYPES = [
        'success' => ['alert-success', 'bi-check-circle-fill'],
        'error'   => ['alert-danger',  'bi-x-octagon-fill'],
        'warning' => ['alert-warning', 'bi-exclamation-triangle-fill'],
        'info'    => ['alert-info',    'bi-info-circle-fill'],
    ];

    /**
     * Afegeix un missatge d'un tipus concret.
     *
     * @throws InvalidArgumentException Si el tipus no és vàlid.
     */
    public static function add(string $type, string $message): void
    {
        if (!isset(self::TYPES[$type])) {
            throw new InvalidArgumentException("Tipus de missatge flash no vàlid: $type");
        }
        $_SESSION[self::KEY][] = ['type' => $type, 'message' => $message];
    }

    public static function success(string $message): void
    {
        self::add('success', $message);
    }

    public static function error(string $message): void
    {
        self::add('error', $message);
    }

    public static function warning(string $message): void
    {
        self::add('warning', $message);
    }

    public static function info(string $message): void
    {
        self::add('info', $message);
    }

    public static function has(): bool
    {
        return !empty($_SESSION[self::KEY]);
    }

    public static function display(): string
    {
        if (!self::has()) {
            return '';
        }

        $html = '';
        foreach ($_SESSION[self::KEY] as $flash) {
            [$class, $icon] = self::TYPES[$flash['type']];
            $html .= sprintf(
                '<div class="alert %s alert-dismissible fade show flash-message d-flex align-items-center" role="alert">'
                . '<i class="bi %s me-2"></i><div>%s</div>'
                . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tancar"></button>'
                . '</div>',
                $class,
                $icon,
                htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8')
            );
        }

        unset($_SESSION[self::KEY]);
        return $html;
    }

    /**
     * Guarda el valor escrit pel usuari i els errors del formulari.
     *
     * @param array<string,string> $input  Valors del formulari.
     * @param array<string,string> $errors Errors per camp.
     */
    public static function setOld(array $input, array $errors = []): void
    {
        $_SESSION[self::OLD_KEY] = ['input' => $input, 'errors' => $errors];
    }

    /**
     * Recupera (i esborra) els valors i errors guardats amb setOld().
     *
     * @return array{input: array<string,string>, errors: array<string,string>}
     */
    public static function pullOld(): array
    {
        $old = $_SESSION[self::OLD_KEY] ?? ['input' => [], 'errors' => []];
        unset($_SESSION[self::OLD_KEY]);
        return $old;
    }
}
