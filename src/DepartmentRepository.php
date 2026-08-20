<?php

namespace App;

use PDO;
use InvalidArgumentException;

/**
 * DepartmentRepository
 *
 * Matches the actual DB schema: departments(id, name, description, created_at).
 * Results are aliased back to department_id / department_name so the REST
 * API, JS and HTML (which were written against those names) don't need to
 * change.
 */
class DepartmentRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** @return array<int, array> */
    public function getAll(): array
    {
        $sql = "SELECT d.id AS department_id, d.name AS department_name, d.description,
                       COUNT(e.id) AS employee_count
                FROM departments d
                LEFT JOIN employees e ON e.department_id = d.id
                GROUP BY d.id, d.name, d.description
                ORDER BY d.name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id AS department_id, name AS department_name, description
             FROM departments WHERE id = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $this->validate($data);

        $stmt = $this->db->prepare(
            "INSERT INTO departments (name, description) VALUES (?, ?)"
        );
        $stmt->execute([
            trim($data['department_name']),
            $data['description'] ?? null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $this->validate($data);

        $stmt = $this->db->prepare(
            "UPDATE departments SET name = ?, description = ? WHERE id = ?"
        );
        return $stmt->execute([
            trim($data['department_name']),
            $data['description'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM departments WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function hasEmployees(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees WHERE department_id = ?");
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function validate(array $data): void
    {
        if (empty($data['department_name']) || trim($data['department_name']) === '') {
            throw new InvalidArgumentException('Department name is required.');
        }
    }
}
