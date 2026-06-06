<?php
require_once 'config/db.php';
$tables = ['chats', 'chat_messages', 'quick_replies'];
foreach ($tables as $table) {
    try {
        $count = $conn->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "$table: $count records\n";
    } catch (Exception $e) {
        echo "$table: Error - " . $e->getMessage() . "\n";
    }
}
