<?php
require __DIR__ . '/api.php';

$userId = require_login();
require_post();

$data = request_data();
$id = valid_id($data['id'] ?? null);
if ($id === null) {
    json_response(['success' => false, 'message' => 'Vazifa topilmadi.'], 404);
}

[$fields, $error] = task_fields($data);
if ($error) {
    json_response(['success' => false, 'message' => $error], 422);
}

$db = new Database();
$task = $db->select('tasks', 'id', 'id = ? AND user_id = ?', [$id, $userId], 'ii');
if (!$task) {
    json_response(['success' => false, 'message' => 'Vazifa topilmadi.'], 404);
}

if ($db->update('tasks', $fields, 'id = ? AND user_id = ?', [$id, $userId], 'ii') === false) {
    json_response(['success' => false, 'message' => 'Özgarişlarni saqlab bölmadi.'], 500);
}

json_response(['success' => true, 'message' => 'Vazifa yangilandi.']);
