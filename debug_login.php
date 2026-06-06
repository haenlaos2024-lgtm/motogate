<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Login Dependencies</h1>";

echo "Testing require_once '../config/db.php'... ";
try {
    require_once 'config/db.php';
    echo "<b style='color:green'>SUCCESS</b><br>";
} catch (Exception $e) {
    echo "<b style='color:red'>FAILED: " . $e->getMessage() . "</b><br>";
}

echo "Testing require_once '../includes/activity_logger.php'... ";
try {
    require_once 'includes/activity_logger.php';
    echo "<b style='color:green'>SUCCESS</b><br>";
} catch (Exception $e) {
    echo "<b style='color:red'>FAILED: " . $e->getMessage() . "</b><br>";
}

if (function_exists('log_activity')) {
    echo "<b style='color:green'>Function log_activity() exists!</b><br>";
} else {
    echo "<b style='color:red'>Function log_activity() NOT found!</b><br>";
}

echo "<h2>Database Connection:</h2>";
if (isset($conn)) {
    echo "<b style='color:green'>Variable \$conn is defined.</b><br>";
    try {
        $stmt = $conn->query("SELECT id, username FROM users LIMIT 1");
        $user = $stmt->fetch();
        echo "Test Query Result: " . ($user ? "User found (" . $user['username'] . ")" : "No users in table");
    } catch (Exception $e) {
        echo "<b style='color:red'>Query Failed: " . $e->getMessage() . "</b>";
    }
} else {
    echo "<b style='color:red'>Variable \$conn is NOT defined!</b>";
}
?>
