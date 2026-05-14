<?php
require_once '../config/database.php';
require_once 'functions.php';

header('Content-Type: application/json');

if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    echo json_encode([]);
    exit();
}

$current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$other_user_id = (int)$_GET['user_id'];

$conversation = getConversation($current_user_id, $other_user_id);
if (!$conversation) {
    echo json_encode([]);
    exit();
}

$messages = getMessages($conversation['id']);
echo json_encode($messages);
?>