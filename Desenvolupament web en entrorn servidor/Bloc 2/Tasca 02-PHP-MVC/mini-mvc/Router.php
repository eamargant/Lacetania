<?php

declare(strict_types=1);

/**
 * Router personalitzat.
 *
 * - Registra rutes GET/POST i les associa a [Controlador, mètode].
 * - Suporta paràmetres dinàmics, p. ex. /tasques/{id}/edit.
 * - Comprova primer les rutes fixes i després les dinàmiques, de manera
 *   que /tasques/create no es confon mai amb /tasques/{id}.
 * - Calcula automàticament el basePath (carpeta on està instal·lada l'app)
 *   a partir de $_SERVER['SCRIPT_NAME'], per funcionar a qualsevol carpeta.
 * - Si cap ruta coincideix, mostra la pàgina 404.
 */
class Router
{
    /** @var array<string, array<string, array{0:class-string, 1:string}>> */
    private array $routes = ['GET' => [], 'POST' => []];

    /** Carpeta base de l'aplicació (sense barra final), p. ex. "/Bloc 2/Tasca 02-PHP-MVC/mini-mvc". */
    private static string $basePath = '';

    public function __construct()
    {
        self::$basePath = self::detectBasePath();
    }

    /**
     * Calcula el basePath a partir del script que s'està executant (index.php).
     */
    private static function detectBasePath(): string
    {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        return rtrim($dir, '/');
    }

    /**
     * Registra una ruta GET.
     *
     * @param array{0:class-string, 1:string} $handler
     */
    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    /**
     * Registra una ruta POST.
     *
     * @param array{0:class-string, 1:string} $handler
     */
    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    /**
     * Resol la petició actual i executa el controlador corresponent.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri    = $this->currentPath();
        $routes = $this->routes[$method] ?? [];

        // 1) Rutes fixes (sense paràmetres): coincidència exacta
        foreach ($routes as $path => $handler) {
            if (!str_contains($path, '{') && $path === $uri) {
                $this->call($handler, []);
                return;
            }
        }

        // 2) Rutes dinàmiques: {param} -> segment qualsevol (sense "/")
        foreach ($routes as $path => $handler) {
            if (!str_contains($path, '{')) {
                continue;
            }
            $pattern = '#^' . preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $path) . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $this->call($handler, $matches);
                return;
            }
        }

        // 3) Cap coincidència
        self::notFound();
    }

    /**
     * Mostra la pàgina 404.
     */
    public static function notFound(): void
    {
        (new HomeController())->notFound();
    }

    /**
     * Genera una URL absoluta dins de l'aplicació, tenint en compte el basePath.
     * Els segments de la carpeta base es codifiquen (p. ex. espais -> %20).
     */
    public static function url(string $path = '/'): string
    {
        $base = implode('/', array_map('rawurlencode', explode('/', self::$basePath)));
        return $base . '/' . ltrim($path, '/');
    }

    /**
     * Retorna la ruta sol·licitada sense el basePath ni la query string.
     */
    private function currentPath(): string
    {
        $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

        if (self::$basePath !== '' && str_starts_with($uri, self::$basePath)) {
            $uri = substr($uri, strlen(self::$basePath));
        }
        // Permet també accedir com .../index.php/tasques
        if (str_starts_with($uri, '/index.php')) {
            $uri = substr($uri, strlen('/index.php'));
        }

        return $this->normalize($uri);
    }

    /**
     * Normalitza una ruta: sempre comença per "/" i no acaba en "/".
     */
    private function normalize(string $path): string
    {
        return '/' . trim($path, '/');
    }

    /**
     * Instancia el controlador i crida el mètode amb els paràmetres de la ruta.
     *
     * @param array{0:class-string, 1:string} $handler
     * @param array<int, string>              $params
     */
    private function call(array $handler, array $params): void
    {
        [$class, $method] = $handler;
        $controller = new $class();
        $controller->$method(...$params);
    }
}
