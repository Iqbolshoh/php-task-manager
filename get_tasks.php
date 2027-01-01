<?php
require __DIR__ . '/api.php';

$userId = require_login();

$db = new Database();
// Open tasks first, then by nearest deadline (tasks without one last), newest first.
$tasks = $db->select(
    'tasks',
    'id, title, description, deadline, is_completed, created_at',
    'user_id = ? ORDER BY is_completed, deadline IS NULL, deadline, id DESC',
    [$userId],
    'i'
);

if ($tasks === false) {
    json_response(['success' => false, 'message' => 'Vazifalarni yuklab bölmadi.'], 500);
}

json_response(['success' => true, 'tasks' => $tasks]);
