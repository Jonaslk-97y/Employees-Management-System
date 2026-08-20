<?php

/**
 * Shared bootstrap for all /api endpoints:
 * - starts the session (API is protected by the same login as the UI)
 * - loads DB connection + repository classes
 * - provides a small JSON response helper
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/EmployeeRepository.php';
require_once __DIR__ . '/../src/DepartmentRepository.php';

header('Content-Type: application/json; charset=utf-8');

function requireAuth(): void
{
    if (empty($_SESSION['authenticated'])) {
        jsonResponse(['error' => 'Unauthorized. Please log in.'], 401);
    }
}

function jsonResponse($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}
