<?php
/**
 * REST endpoint: /api/departments.php
 *
 * GET    /api/departments.php       -> list all departments (+ employee_count)
 * GET    /api/departments.php?id=2  -> single department
 * POST   /api/departments.php       -> create department (JSON body)
 * PUT    /api/departments.php?id=2  -> update department  (JSON body)
 * DELETE /api/departments.php?id=2  -> delete department (blocked if it still has employees)
 *
 * If Apache mod_rewrite + AllowOverride are enabled, api/.htaccess also
 * exposes the pretty paths /api/departments and /api/departments/2.
 */

require_once __DIR__ . '/bootstrap.php';

requireAuth();

$pdo = getDbConnection();
$repo = new App\DepartmentRepository($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

try {
    switch ($method) {

        case 'GET':
            if ($id) {
                $dept = $repo->getById($id);
                if (!$dept) {
                    jsonResponse(['error' => 'Department not found.'], 404);
                }
                jsonResponse(['data' => $dept]);
            }
            $departments = $repo->getAll();
            jsonResponse(['data' => $departments, 'count' => count($departments)]);
            break;

        case 'POST':
            $body = getJsonBody();
            $newId = $repo->create($body);
            jsonResponse(['message' => 'Department created.', 'data' => $repo->getById($newId)], 201);
            break;

        case 'PUT':
            if (!$id) {
                jsonResponse(['error' => 'Department id is required.'], 400);
            }
            if (!$repo->getById($id)) {
                jsonResponse(['error' => 'Department not found.'], 404);
            }
            $body = getJsonBody();
            $repo->update($id, $body);
            jsonResponse(['message' => 'Department updated.', 'data' => $repo->getById($id)]);
            break;

        case 'DELETE':
            if (!$id) {
                jsonResponse(['error' => 'Department id is required.'], 400);
            }
            if (!$repo->getById($id)) {
                jsonResponse(['error' => 'Department not found.'], 404);
            }
            if ($repo->hasEmployees($id)) {
                jsonResponse(['error' => 'Cannot delete a department that still has employees assigned to it.'], 409);
            }
            $repo->delete($id);
            jsonResponse(['message' => 'Department deleted.']);
            break;

        default:
            jsonResponse(['error' => 'Method not allowed.'], 405);
    }
} catch (InvalidArgumentException $e) {
    jsonResponse(['error' => $e->getMessage()], 422);
} catch (PDOException $e) {
    jsonResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
}
