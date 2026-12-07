<?php
/**
 * ====================================================================
 * EXPLORADORES DE LA FAUNA POTOSINA
 * Clase Base de Modelos para Operaciones Seguras con PDO
 * ====================================================================
 */

require_once ROOT_PATH . DS . 'config' . DS . 'Database.php';

abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Ejecuta una consulta preparada con parámetros
     */
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Obtiene todos los registros resultantes
     */
    protected function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Obtiene un único registro (o null si no existe)
     */
    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $row = $this->query($sql, $params)->fetch();
        return is_array($row) ? $row : null;
    }

    /**
     * Obtiene un único valor escalar (ej. COUNT(*))
     */
    protected function fetchColumn(string $sql, array $params = []): mixed
    {
        return $this->query($sql, $params)->fetchColumn();
    }

    /**
     * Inserta un registro de manera segura
     */
    protected function insert(string $table, array $data): int
    {
        $fields = array_keys($data);
        $placeholders = array_map(fn($f) => ":{$f}", $fields);

        $sql = "INSERT INTO `{$table}` (`" . implode('`, `', $fields) . "`) " .
               "VALUES (" . implode(', ', $placeholders) . ")";

        $this->query($sql, $data);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Actualiza registros de manera segura
     */
    protected function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $setClauses = [];
        $params = [];

        foreach ($data as $field => $val) {
            $setClauses[] = "`{$field}` = :set_{$field}";
            $params["set_{$field}"] = $val;
        }

        $sql = "UPDATE `{$table}` SET " . implode(', ', $setClauses) . " WHERE {$where}";
        $stmt = $this->query($sql, array_merge($params, $whereParams));
        return $stmt->rowCount();
    }

    /**
     * Elimina registros de manera segura
     */
    protected function delete(string $table, string $where, array $whereParams = []): int
    {
        $sql = "DELETE FROM `{$table}` WHERE {$where}";
        $stmt = $this->query($sql, $whereParams);
        return $stmt->rowCount();
    }

    /**
     * Retorna el último ID autoincremental
     */
    protected function lastInsertId(): int
    {
        return (int)$this->db->lastInsertId();
    }

    /**
     * Inicia una transacción SQL segura
     */
    protected function beginTransaction(): bool
    {
        return $this->db->beginTransaction();
    }

    /**
     * Confirma una transacción SQL
     */
    protected function commit(): bool
    {
        return $this->db->commit();
    }

    /**
     * Revierte una transacción SQL en caso de error
     */
    protected function rollBack(): bool
    {
        if ($this->db->inTransaction()) {
            return $this->db->rollBack();
        }
        return false;
    }
}
