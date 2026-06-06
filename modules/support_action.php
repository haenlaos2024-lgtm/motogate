<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$chat_id = isset($_POST['chat_id']) ? (int)$_POST['chat_id'] : 0;
$admin_id = $_SESSION['user_id'];

if (!$chat_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Chat ID']);
    exit();
}

try {
    // 1. Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid file type']);
            exit();
        }

        $upload_dir = '../uploads/chat/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_filename = uniqid('chat_') . '.' . $ext;
        $file_path = 'uploads/chat/' . $new_filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
            // Save to DB
            $stmt = $conn->prepare("INSERT INTO chat_messages (chat_id, sender_type, sender_id, message_type, file_path) VALUES (?, 'admin', ?, 'image', ?)");
            $stmt->execute([$chat_id, $admin_id, $file_path]);
            
            // Update last message in chats table
            $conn->prepare("UPDATE chats SET last_message = '[ຮູບພາບ]', updated_at = CURRENT_TIMESTAMP WHERE id = ?")->execute([$chat_id]);
            
            echo json_encode(['status' => 'success', 'message_type' => 'image', 'file_path' => $file_path]);
            exit();
        }
    }

    // 2. Handle Text Message
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    if ($message !== '') {
        $stmt = $conn->prepare("INSERT INTO chat_messages (chat_id, sender_type, sender_id, message_type, message_content) VALUES (?, 'admin', ?, 'text', ?)");
        $stmt->execute([$chat_id, $admin_id, $message]);
        
        // Update last message in chats table
        $conn->prepare("UPDATE chats SET last_message = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?")->execute([$message, $chat_id]);
        
        echo json_encode(['status' => 'success', 'message_type' => 'text', 'message' => $message]);
        exit();
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
