<?php
require_once 'config/db.php';
try {
    $stmt = $conn->query("SELECT id, customer_name FROM chats");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id'] . " | Name: " . $row['customer_name'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
