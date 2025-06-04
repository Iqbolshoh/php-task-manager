<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ./login/');
    exit;
}

include "./config.php";
$db = new Database();

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$deadline = $_POST['deadline'] ?? '';

if (empty($title) || empty($description) || empty($deadline)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

$inserted = $db->insert('tasks', ['user_id' => $_SESSION['user']['id'], 'title' => $title, 'description' => $description, 'deadline' => $deadline]);

if ($inserted) {
    echo json_encode(['success' => true, 'message' => 'Task added successfully.']);
    exit;
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add task.']);
    exit;
}