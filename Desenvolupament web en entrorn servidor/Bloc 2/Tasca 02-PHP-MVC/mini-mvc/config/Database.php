<?php

declare(strict_types=1);

/**
 * Connexió a la base de dades MySQL amb PDO.
 *
 * Implementa el patró Singleton: només existeix una instància (i per tant
 * una sola connexió PDO) durant tota la petició.
 */
class Database
{
    private const DB_NAME = 'mini_mvc';
    private const DB_USER = 'root';
    private const DB_PASS = 'root';
    private const CHARSET = 'utf8mb4';

    private static ?Database $instance = null;

    private PDO $connection;

    /**
     * Constructor privat: crea la connexió PDO.
     *
     * @throws RuntimeException Si no es pot connectar a la base de dades.
     */
    private function __construct()
    {
        $host = getenv('DB_HOST') ?: 'db';
        $dsn  = sprintf('mysql:host=%s;dbname=%s;charset=%s', $host, self::DB_NAME, self::CHARSET);

        try {
            $this->connection = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('No s\'ha pogut connectar a la base de dades: ' . $e->getMessage(), 0, $e);
        }
    }

    private function __clone()
    {
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
