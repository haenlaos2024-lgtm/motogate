<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$chat_id = isset($_GET['chat_id']) ? (int)$_GET['chat_id'] : 0;
$last_id = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;

if (!$chat_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Chat ID']);
    exit();
}

try {
    $stmt = $conn->prepare("SELECT id, sender_type, message_type, message_content, file_path, DATE_FORMAT(created_at, '%h:%i %p') as time 
                            FROM chat_messages 
                            WHERE chat_id = ? AND id > ? 
                            ORDER BY id ASC");
    $stmt->execute([$chat_id, $last_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'messages' => $messages
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
