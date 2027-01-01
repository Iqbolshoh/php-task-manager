<?php
/**
 * Shared bootstrap for the JSON task endpoints:
 * session, JSON responses, login and method checks, input validation.
 */

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

require_once __DIR__ . '/config.php';

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function require_login(): int
{
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        json_response(['success' => false, 'message' => 'Avval tizimga kiring.'], 401);
    }

    return (int) $_SESSION['user']['id'];
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        json_response(['success' => false, 'message' => 'Faqat POST sörov qabul qilinadi.'], 405);
    }
}

/** Reads form fields or a JSON body, whichever the client sent. */
function request_data(): array
{
    if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        $data = json_decode(file_get_contents('php://input'), true);
        return is_array($data) ? $data : [];
    }

    return $_POST;
}

/** Positive integer id or null. */
function valid_id($value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

/**
 * Validates title / description / deadline.
 * Returns [fields, null] on success or [null, error message].
 */
function task_fields(array $data): array
{
    $title = trim((string) ($data['title'] ?? ''));
    $description = trim((string) ($data['description'] ?? ''));
    $deadline = trim((string) ($data['deadline'] ?? ''));

    if ($title === '') {
        return [null, 'Vazifa nomini kiriting.'];
    }
    if (mb_strlen($title) > 255) {
        return [null, 'Vazifa nomi 255 belgidan oşmasin.'];
    }
    if (mb_strlen($description) > 5000) {
        return [null, 'Izoh 5000 belgidan oşmasin.'];
    }

    if ($deadline === '') {
        $deadline = null;
    } else {
        $date = DateTime::createFromFormat('!Y-m-d', $deadline);
        if (!$date || $date->format('Y-m-d') !== $deadline) {
            return [null, 'Muddat notöğri kiritilgan.'];
        }
    }

    return [[
        'title' => $title,
        'description' => $description === '' ? null : $description,
        'deadline' => $deadline,
    ], null];
}
