<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ./login/');
    exit;
}

include "./config.php";
$db = new Database();

$tasks = $db->select('tasks', '*', 'user_id = ?', [$_SESSION['user']['id']], 'i');

header('Content-Type: application/json');
echo json_encode($tasks);