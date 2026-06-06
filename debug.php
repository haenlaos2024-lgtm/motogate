<?php
// 1. เปิดการแสดง Error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>--- System Debug ---</h2>";

// 2. เช็คการเชื่อมต่อฐานข้อมูล
echo "<h3>Testing Database:</h3>";
try {
    if (file_exists('config/db.php')) {
        require_once 'config/db.php';
        echo "✅ File config/db.php: Found!<br>";
        if (isset($conn) && $conn) {
            echo "✅ Database Connection: Success!<br>";
        }
    } else {
        echo "❌ File config/db.php: NOT FOUND!<br>";
    }
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage() . "<br>";
}

// 3. เช็คไฟล์สำคัญอื่นๆ
echo "<h3>Checking Files:</h3>";
$files = ['index.php', 'setup_db.php', 'includes/activity_logger.php', 'modules/login.php'];
foreach ($files as $f) {
    if (file_exists($f)) {
        echo "✅ $f: Found<br>";
    } else {
        echo "❌ $f: NOT FOUND!<br>";
    }
}
?>