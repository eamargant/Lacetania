<?php

declare(strict_types=1);

/**
 * Controlador base amb les utilitats comunes a tots els controladors:
 * pintar vistes amb el layout i fer redireccions.
 */
abstract class Controller
{
    /**
     * Pinta una vista dins del layout (header + vista + footer).
     *
     * @param string               $view Ruta de la vista dins de views/, sense ".php" (p. ex. "tasques/index").
     * @param array<string, mixed> $data Variables que estaran disponibles a la vista.
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewsDir = __DIR__ . '/../views/';

        require $viewsDir . 'layouts/header.php';
        require $viewsDir . $view . '.php';
        require $viewsDir . 'layouts/footer.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . Router::url($path));
        exit;
    }
}
