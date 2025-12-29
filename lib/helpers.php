<?php

declare(strict_types=1);

use EduTK\Config\Database;

require_once __DIR__ . '/../config/database.php';

/**
 * Ensure session has been started.
 */
function ensure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_lifetime' => 60 * 60 * 24 * 7, // 7 days
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
    }
}

/**
 * Retrieve a shared PDO instance.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = (new Database())->getConnection();

    // Make sure strict SQL mode
    $pdo->exec("SET sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");

    return $pdo;
}

/**
 * Return the JSON-decoded request body.
 */
function json_input(?array $override = null): array
{
    static $cached = null;

    if ($override !== null) {
        $cached = $override;
        return $cached;
    }

    if ($cached !== null) {
        return $cached;
    }

    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        $cached = [];
        return $cached;
    }

    $payload = json_decode($raw, true);

    if ($payload === null && json_last_error() !== JSON_ERROR_NONE) {
        json_response(['success' => false, 'message' => 'Invalid JSON payload'], 400);
    }

    $cached = $payload ?: [];

    return $cached;
}

/**
 * Send a JSON response and exit.
 */
function json_response(array $body, int $status = 200): void
{
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        http_response_code($status);
    }

    echo json_encode($body);
    exit;
}

/**
 * Ensure the request method matches.
 */
function require_method(string $method): void
{
    $actual = request_method();
    if (strcasecmp($actual, $method) !== 0) {
        json_response(
            [
                'success' => false,
                'message' => sprintf('Method %s not allowed', $actual),
            ],
            405
        );
    }
}

/**
 * Trim and sanitize simple strings.
 */
function clean(string $value): string
{
    return trim(strip_tags($value));
}

/**
 * Require the current user to be authenticated.
 *
 * @return array{id:int,username:string,role:string}
 */
function require_auth(): array
{
    ensure_session();

    if (!isset($_SESSION['user_id'])) {
        json_response(['success' => false, 'message' => 'Authentication required'], 401);
    }

    $stmt = db()->prepare('SELECT id, username, role FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        session_destroy();
        json_response(['success' => false, 'message' => 'Invalid session'], 401);
    }

    return $user;
}

/**
 * Get authenticated user if any (without forcing).
 *
 * @return array|null
 */
function current_user(): ?array
{
    ensure_session();

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, username, role FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        session_destroy();
        return null;
    }

    return $user;
}

/**
 * Convert snake_case keys in PDO results to camelCase for frontend consistency.
 */
function camel_case_keys(array $data): array
{
    $converted = [];
    foreach ($data as $key => $value) {
        $converted[preg_replace_callback('/_([a-z])/', fn ($matches) => strtoupper($matches[1]), $key)] = $value;
    }
    return $converted;
}

/**
 * Require the current user to be an admin.
 *
 * @return array{id:int,username:string,role:string}
 */
function require_admin(): array
{
    $user = require_auth();
    if (($user['role'] ?? '') !== 'admin') {
        json_response(['success' => false, 'message' => 'Admin privileges required'], 403);
    }
    return $user;
}

/**
 * Resolve the effective HTTP method, honoring overrides sent via POST.
 */
function request_method(): string
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method !== 'POST') {
        return $method;
    }

    $override = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? null;

    if (!$override && isset($_POST['_method'])) {
        $override = $_POST['_method'];
    }

    if (!$override) {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if ($contentType === '' || stripos($contentType, 'application/json') !== false) {
            $payload = json_input();
            if (isset($payload['_method'])) {
                $override = $payload['_method'];
                unset($payload['_method']);
                json_input($payload);
            }
        }
    }

    if ($override) {
        $override = strtoupper((string) $override);
        if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
            return $override;
        }
    }

    return $method;
}
