<?php
require __DIR__ . '/api.php';

$userId = require_login();
require_post();

$data = request_data();
$id = valid_id($data['id'] ?? null);
$db = new Database();
$task = $id === null ? [] : $db->select('tasks', 'is_completed', 'id = ? AND user_id = ?', [$id, $userId], 'ii');

if (!$task) {
    json_response(['success' => false, 'message' => 'Vazifa topilmadi.'], 404);
}

$completed = $task[0]['is_completed'] ? 0 : 1;
if ($db->update('tasks', ['is_completed' => $completed], 'id = ? AND user_id = ?', [$id, $userId], 'ii') === false) {
    json_response(['success' => false, 'message' => 'Holatni özgartirib bölmadi.'], 500);
}

json_response(['success' => true, 'is_completed' => $completed]);
