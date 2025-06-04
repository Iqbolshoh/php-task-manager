<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ./login/');
    exit;
}

include "./config.php";
$db = new Database();

$task_id = $_POST['id'] ?? null;
$deleted = $db->delete('tasks', 'user_id = ? and id = ?', [$_SESSION['user']['id'], $task_id], 'ii');

if ($deleted) {
    echo json_encode(['success' => true, 'message' => 'Task added successfully.']);
    exit;
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add task.']);
    exit;
}