<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/db.php';

echo "<h1>Minimal Setup</h1>";

$tables = [
    "users" => "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(255),
        role ENUM('admin', 'user') DEFAULT 'user',
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $name => $sql) {
    try {
        $conn->exec($sql);
        echo "<p style='color:green'>Table '$name' created/verified.</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red'>Error creating table '$name': " . $e->getMessage() . "</p>";
    }
}

// Add admin user
try {
    $check = $conn->query("SELECT COUNT(*) FROM users WHERE username = 'admin'")->fetchColumn();
    if ($check == 0) {
        $pass = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->exec("INSERT INTO users (username, password, full_name, role) VALUES ('admin', '$pass', 'Admin', 'admin')");
        echo "<p style='color:green'>Admin user created.</p>";
    } else {
        echo "<p>Admin user already exists.</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red'>Error adding admin: " . $e->getMessage() . "</p>";
}

echo "<a href='index.php'>Go to Website</a>";
?>
