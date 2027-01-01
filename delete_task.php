<?php
require __DIR__ . '/api.php';

$userId = require_login();
require_post();

$id = valid_id(request_data()['id'] ?? null);
$deleted = $id === null ? 0 : (new Database())->delete('tasks', 'id = ? AND user_id = ?', [$id, $userId], 'ii');

if ($deleted === false) {
    json_response(['success' => false, 'message' => 'Vazifani öçirib bölmadi.'], 500);
}
if ($deleted === 0) {
    json_response(['success' => false, 'message' => 'Vazifa topilmadi.'], 404);
}

json_response(['success' => true, 'message' => 'Vazifa öçirildi.']);
