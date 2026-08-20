<?php
/**
 * REST endpoint: /api/employees.php
 *
 * GET    /api/employees.php                -> list all employees (optional ?search=&department_id=)
 * GET    /api/employees.php?id=5            -> full details of one employee (with linked department)
 * POST   /api/employees.php                 -> create employee   (JSON body)
 * PUT    /api/employees.php?id=5            -> update employee   (JSON body)
 * DELETE /api/employees.php?id=5            -> delete employee
 *
 * If Apache mod_rewrite + AllowOverride are enabled, api/.htaccess also
 * exposes the pretty paths /api/employees and /api/employees/5.
 */

require_once __DIR__ . '/bootstrap.php';

requireAuth();

$pdo = getDbConnection();
$repo = new App\EmployeeRepository($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

try {
    switch ($method) {

        case 'GET':
            if ($id) {
                $employee = $repo->getById($id);
                if (!$employee) {
                    jsonResponse(['error' => 'Employee not found.'], 404);
                }
                jsonResponse(['data' => $employee]);
            }

            $search = isset($_GET['search']) ? trim($_GET['search']) : null;
            $deptId = isset($_GET['department_id']) && $_GET['department_id'] !== ''
                ? (int) $_GET['department_id']
                : null;

            $employees = $repo->getAll($search, $deptId);
            jsonResponse(['data' => $employees, 'count' => count($employees)]);
            break;

        case 'POST':
            $body = getJsonBody();
            $newId = $repo->create($body);
            $employee = $repo->getById($newId);
            jsonResponse(['message' => 'Employee created.', 'data' => $employee], 201);
            break;

        case 'PUT':
            if (!$id) {
                jsonResponse(['error' => 'Employee id is required.'], 400);
            }
            if (!$repo->getById($id)) {
                jsonResponse(['error' => 'Employee not found.'], 404);
            }
            $body = getJsonBody();
            $repo->update($id, $body);
            $employee = $repo->getById($id);
            jsonResponse(['message' => 'Employee updated.', 'data' => $employee]);
            break;

        case 'DELETE':
            if (!$id) {
                jsonResponse(['error' => 'Employee id is required.'], 400);
            }
            if (!$repo->getById($id)) {
                jsonResponse(['error' => 'Employee not found.'], 404);
            }
            $repo->delete($id);
            jsonResponse(['message' => 'Employee deleted.']);
            break;

        default:
            jsonResponse(['error' => 'Method not allowed.'], 405);
    }
} catch (InvalidArgumentException $e) {
    jsonResponse(['error' => $e->getMessage()], 422);
} catch (PDOException $e) {
    // Catches e.g. FK constraint violations
    jsonResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
}
