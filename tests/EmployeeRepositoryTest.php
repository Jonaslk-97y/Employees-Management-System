<?php

namespace Tests;

use App\EmployeeRepository;
use App\DepartmentRepository;
use InvalidArgumentException;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the Employee CRUD feature (App\EmployeeRepository).
 *
 * Uses an in-memory SQLite database instead of MySQL so the suite runs
 * fast and needs no external services. EmployeeRepository only relies
 * on standard SQL/PDO features, so the same class is exercised here as
 * in the live application (api/employees.php).
 */
class EmployeeRepositoryTest extends TestCase
{
    private PDO $pdo;
    private EmployeeRepository $employees;
    private DepartmentRepository $departments;
    private int $itDeptId;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->pdo->exec('
            CREATE TABLE departments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE,
                description TEXT
            )
        ');

        $this->pdo->exec('
            CREATE TABLE employees (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                position TEXT NOT NULL,
                department_id INTEGER NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            )
        ');

        $this->departments = new DepartmentRepository($this->pdo);
        $this->employees = new EmployeeRepository($this->pdo);

        $this->itDeptId = $this->departments->create([
            'department_name' => 'Information Technology',
            'description' => 'Tech team',
        ]);
    }

    public function testCreateEmployeeStoresRecordAndReturnsId(): void
    {
        $id = $this->employees->create([
            'name' => 'Helvi Nangolo',
            'email' => 'Helvi.Nangolo@Example.com',
            'position' => 'Systems Administrator',
            'department_id' => $this->itDeptId,
        ]);

        $this->assertGreaterThan(0, $id);

        $employee = $this->employees->getById($id);
        $this->assertNotNull($employee);
        $this->assertSame('Helvi Nangolo', $employee['name']);
        // Emails are normalised to lowercase on save.
        $this->assertSame('helvi.nangolo@example.com', $employee['email']);
        $this->assertSame('Information Technology', $employee['department']['department_name']);
    }

    public function testGetAllReturnsAllCreatedEmployees(): void
    {
        $this->employees->create(['name' => 'A', 'email' => 'a@example.com', 'position' => 'Dev', 'department_id' => $this->itDeptId]);
        $this->employees->create(['name' => 'B', 'email' => 'b@example.com', 'position' => 'Dev', 'department_id' => $this->itDeptId]);

        $all = $this->employees->getAll();
        $this->assertCount(2, $all);
    }

    public function testSearchFiltersByNameEmailOrPosition(): void
    {
        $this->employees->create(['name' => 'Maria Amupolo', 'email' => 'maria@example.com', 'position' => 'Accountant', 'department_id' => $this->itDeptId]);
        $this->employees->create(['name' => 'Tomas Haufiku', 'email' => 'tomas@example.com', 'position' => 'Developer', 'department_id' => $this->itDeptId]);

        $results = $this->employees->getAll('maria');
        $this->assertCount(1, $results);
        $this->assertSame('Maria Amupolo', $results[0]['name']);

        $resultsByPosition = $this->employees->getAll('Developer');
        $this->assertCount(1, $resultsByPosition);
        $this->assertSame('Tomas Haufiku', $resultsByPosition[0]['name']);
    }

    public function testFilterByDepartmentId(): void
    {
        $hrId = $this->departments->create(['department_name' => 'Human Resources']);

        $this->employees->create(['name' => 'IT Person', 'email' => 'it@example.com', 'position' => 'Dev', 'department_id' => $this->itDeptId]);
        $this->employees->create(['name' => 'HR Person', 'email' => 'hr@example.com', 'position' => 'Officer', 'department_id' => $hrId]);

        $itOnly = $this->employees->getAll(null, $this->itDeptId);
        $this->assertCount(1, $itOnly);
        $this->assertSame('IT Person', $itOnly[0]['name']);
    }

    public function testUpdateEmployeeChangesFields(): void
    {
        $id = $this->employees->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
            'position' => 'Junior Dev',
            'department_id' => $this->itDeptId,
        ]);

        $this->employees->update($id, [
            'name' => 'Updated Name',
            'email' => 'original@example.com',
            'position' => 'Senior Dev',
            'department_id' => $this->itDeptId,
        ]);

        $updated = $this->employees->getById($id);
        $this->assertSame('Updated Name', $updated['name']);
        $this->assertSame('Senior Dev', $updated['position']);
    }

    public function testDeleteEmployeeRemovesRecord(): void
    {
        $id = $this->employees->create([
            'name' => 'To Delete',
            'email' => 'delete@example.com',
            'position' => 'Temp',
            'department_id' => $this->itDeptId,
        ]);

        $this->assertTrue($this->employees->delete($id));
        $this->assertNull($this->employees->getById($id));
    }

    public function testCreatingEmployeeWithDuplicateEmailThrows(): void
    {
        $this->employees->create([
            'name' => 'First',
            'email' => 'duplicate@example.com',
            'position' => 'Dev',
            'department_id' => $this->itDeptId,
        ]);

        $this->expectException(InvalidArgumentException::class);

        $this->employees->create([
            'name' => 'Second',
            'email' => 'duplicate@example.com',
            'position' => 'Dev',
            'department_id' => $this->itDeptId,
        ]);
    }

    public function testCreatingEmployeeWithInvalidEmailThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->employees->create([
            'name' => 'Bad Email',
            'email' => 'not-an-email',
            'position' => 'Dev',
            'department_id' => $this->itDeptId,
        ]);
    }

    public function testCreatingEmployeeWithMissingFieldsThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->employees->create([
            'name' => '',
            'email' => 'missing@example.com',
            'position' => 'Dev',
            'department_id' => $this->itDeptId,
        ]);
    }
}
