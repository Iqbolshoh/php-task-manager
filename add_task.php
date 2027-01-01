<?php
require __DIR__ . '/api.php';

$userId = require_login();
require_post();

[$fields, $error] = task_fields(request_data());
if ($error) {
    json_response(['success' => false, 'message' => $error], 422);
}

$db = new Database();
$id = $db->insert('tasks', ['user_id' => $userId] + $fields);

if ($id === false) {
    json_response(['success' => false, 'message' => 'Vazifani saqlab bölmadi.'], 500);
}

json_response(['success' => true, 'message' => 'Vazifa qöşildi.', 'id' => $id], 201);
