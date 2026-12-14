<?php

declare(strict_types=1);

require_once __DIR__ . '/Controller.php';

/**
 * Controlador de les pàgines generals: inici i error 404.
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home/index', [
            'title'  => 'Inici',
            'active' => 'home',
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->render('home/404', [
            'title'  => 'Pàgina no trobada',
            'active' => '',
        ]);
    }
}
