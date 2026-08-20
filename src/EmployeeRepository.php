<?php

namespace App;

use PDO;
use InvalidArgumentException;

/**
 * EmployeeRepository
 *
 * Matches the actual DB schema:
 *   employees(id, name, email, position, department_id, created_at, updated_at)
 *   departments(id, name, description, created_at)
 *
 * Results are aliased back to employee_id / department_id / department_name
 * so the REST API, JS and HTML (written against those names) don't need
 * to change.
 */
class EmployeeRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Fetch employees, optionally filtered by a search term (name/email/position)
     * and/or a department id.
     *
     * @return array<int, array>
     */
    public function getAll(?string $search = null, ?int $departmentId = null): array
    {
        $sql = "SELECT e.id AS employee_id, e.name, e.email, e.position,
                       e.department_id, d.name AS department_name
                FROM employees e
                JOIN departments d ON d.id = e.department_id
                WHERE 1 = 1";
        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= " AND (e.name LIKE ? OR e.email LIKE ? OR e.position LIKE ?)";
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($departmentId !== null) {
            $sql .= " AND e.department_id = ?";
            $params[] = $departmentId;
        }

        $sql .= " ORDER BY e.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Full details of a single employee, including its linked department. */
    public function getById(int $id): ?array
    {
        $sql = "SELECT e.id AS employee_id, e.name, e.email, e.position,
                       e.department_id, e.created_at, e.updated_at,
                       d.id AS dept_id, d.name AS department_name, d.description AS dept_description
                FROM employees e
                JOIN departments d ON d.id = e.department_id
                WHERE e.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return [
            'employee_id'   => (int) $row['employee_id'],
            'name'          => $row['name'],
            'email'         => $row['email'],
            'position'      => $row['position'],
            'created_at'    => $row['created_at'],
            'updated_at'    => $row['updated_at'],
            'department'    => [
                'department_id'   => (int) $row['dept_id'],
                'department_name' => $row['department_name'],
                'description'     => $row['dept_description'],
            ],
        ];
    }

    public function create(array $data): int
    {
        $this->validate($data);

        if ($this->emailExists($data['email'])) {
            throw new InvalidArgumentException('An employee with this email already exists.');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO employees (name, email, position, department_id) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            trim($data['name']),
            trim(strtolower($data['email'])),
            trim($data['position']),
            (int) $data['department_id'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $this->validate($data);

        if ($this->emailExists($data['email'], $id)) {
            throw new InvalidArgumentException('An employee with this email already exists.');
        }

        $stmt = $this->db->prepare(
            "UPDATE employees SET name = ?, email = ?, position = ?, department_id = ? WHERE id = ?"
        );
        return $stmt->execute([
            trim($data['name']),
            trim(strtolower($data['email'])),
            trim($data['position']),
            (int) $data['department_id'],
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM employees WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $email = trim(strtolower($email));
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees WHERE email = ? AND id != ?");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees WHERE email = ?");
            $stmt->execute([$email]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    private function validate(array $data): void
    {
        foreach (['name', 'email', 'position', 'department_id'] as $field) {
            if (empty($data[$field]) && $data[$field] !== '0') {
                throw new InvalidArgumentException(ucfirst(str_replace('_', ' ', $field)) . ' is required.');
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('A valid email address is required.');
        }

        if (!is_numeric($data['department_id'])) {
            throw new InvalidArgumentException('A valid department must be selected.');
        }
    }
}
