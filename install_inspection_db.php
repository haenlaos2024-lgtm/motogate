<?php
/**
 * Inspection Center Database Installation Script
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'v1/config/db.php';

echo "<h1>Inspection Center Database Installation</h1>";

$sql_file = 'inspection_centers.sql';

if (!file_exists($sql_file)) {
    die("<p style='color:red'>Error: $sql_file not found!</p>");
}

try {
    $sql = file_get_contents($sql_file);
    
    // Execute the SQL
    $conn->exec($sql);
    
    echo "<p style='color:green; font-weight:bold;'>✅ Inspection tables created and sample data inserted successfully!</p>";
    echo "<p>You can now check the <a href='modules/inspection_centers.php'>Inspection Centers Page</a>.</p>";
    echo "<p style='color:orange'>⚠️ Important: Please delete this file (install_inspection_db.php) and inspection_centers.sql after installation.</p>";

} catch (PDOException $e) {
    echo "<p style='color:red; font-weight:bold;'>❌ Installation Failed:</p>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
?>