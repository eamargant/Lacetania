<?php

declare(strict_types=1);

/**
 * Totes les consultes fan servir sentències preparades per evitar
 * injeccions SQL. Els errors de PDO es propaguen com a PDOException
 * i els gestiona el controlador amb try/catch.
 */
class Tasca
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Retorna totes les tasques (les més noves primer).
     *
     * @return array<int, array{id:int, nom:string}>
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT id, nom FROM tasques ORDER BY id DESC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Busca una tasca pel seu id.
     *
     * @return array{id:int, nom:string}|null La tasca o null si no existeix.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nom FROM tasques WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $tasca = $stmt->fetch();
        return $tasca === false ? null : $tasca;
    }

    /**
     * Crea una tasca nova.
     *
     * @return int Id de la tasca creada.
     */
    public function create(string $nom): int
    {
        $stmt = $this->db->prepare('INSERT INTO tasques (nom) VALUES (:nom)');
        $stmt->execute(['nom' => $nom]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualitza el nom d'una tasca.
     *
     * @return bool True si la consulta s'ha executat correctament.
     */
    public function update(int $id, string $nom): bool
    {
        $stmt = $this->db->prepare('UPDATE tasques SET nom = :nom WHERE id = :id');
        return $stmt->execute(['nom' => $nom, 'id' => $id]);
    }

    /**
     * Elimina una tasca.
     *
     * @return bool True si s'ha eliminat alguna fila.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tasques WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Nombre total de tasques registrades.
     */
    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tasques');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}
