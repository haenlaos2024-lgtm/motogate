<?php
/**
 * Fix Admin Password Script
 */
require_once 'config/db.php';

// สร้าง Hash รหัสผ่านใหม่โดยใช้เครื่องยนต์ PHP ของเซิร์ฟเวอร์โดยตรง
$new_password = password_hash('admin123', PASSWORD_DEFAULT);

try {
    // ลบ admin เก่าถ้ามี
    $conn->prepare("DELETE FROM users WHERE username = 'admin'")->execute();
    
    // เพิ่ม admin ใหม่พร้อมรหัสที่ Generate จากเซิร์ฟเวอร์นี้
    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role, status) VALUES ('admin', ?, 'System Admin', 'superadmin', 'active')");
    $stmt->execute([$new_password]);
    
    echo "<h1 style='color:green'>✅ Reset Admin Success!</h1>";
    echo "<p>Username: <b>admin</b></p>";
    echo "<p>Password: <b>admin123</b></p>";
    echo "<br><a href='modules/login.php'>Go to Login Page</a>";
    echo "<p style='color:red'>⚠️ Please delete this file (fix_admin.php) after login.</p>";
    
} catch (PDOException $e) {
    echo "<h1 style='color:red'>❌ Error:</h1> " . $e->getMessage();
}
?>