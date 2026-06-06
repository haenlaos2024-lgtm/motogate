<?php
require_once 'config/db.php';

// Generate a fresh hash using the server's PHP
$new_password = password_hash('admin123', PASSWORD_DEFAULT);

try {
    // Delete old admin if exists
    $conn->exec("DELETE FROM users WHERE username = 'admin'");
    
    // Insert fresh admin
    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role, status) VALUES (:u, :p, :f, :r, :s)");
    $stmt->execute([
        ':u' => 'admin',
        ':p' => $new_password,
        ':f' => 'System Administrator',
        ':r' => 'admin',
        ':s' => 'active'
    ]);
    
    echo "<h1>Admin password reset successful!</h1>";
    echo "<p>Username: <b>admin</b></p>";
    echo "<p>Password: <b>admin123</b></p>";
    echo "<br><a href='modules/login.php'>Go to Login Page</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
