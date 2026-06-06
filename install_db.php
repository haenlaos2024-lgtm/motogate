<?php
/**
 * Database Installation Script
 * Run this once after uploading the files to your host.
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/db.php';

echo "<h1>MotoGate Database Installation</h1>";

$sql_file = 'complete_database.sql';

if (!file_exists($sql_file)) {
    die("<p style='color:red'>Error: $sql_file not found!</p>");
}

try {
    $sql = file_get_contents($sql_file);
    
    // The SQL file contains multiple queries, PDO exec can handle them if configured
    // but it's safer to split by semicolon for some environments
    $conn->exec($sql);
    
    echo "<p style='color:green; font-weight:bold;'>✅ All tables created and sample data inserted successfully!</p>";
    echo "<p>You can now go to <a href='index.php'>Website Home</a> or <a href='modules/login.php'>Login Page</a>.</p>";
    echo "<p style='color:orange'>⚠️ Important: Please delete this file (install_db.php) and complete_database.sql for security.</p>";

} catch (PDOException $e) {
    echo "<p style='color:red; font-weight:bold;'>❌ Installation Failed:</p>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
?>