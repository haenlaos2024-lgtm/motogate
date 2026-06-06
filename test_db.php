<?php
// Enable error reporting to see what is wrong
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

$host = "sql308.infinityfree.com";
$user = "if0_41997737";
$pass = "9zhdscrrCNrgpY"; // Please double check this password in your dashboard
$db   = "if0_41997737_v1";

try {
    echo "Connecting to $host...<br>";
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<b style='color:green'>Connection Successful!</b><br>";
    
    // Check if tables exist
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "Tables found: " . implode(", ", $tables);
    } else {
        echo "No tables found. Please run setup_db.php";
    }

} catch(PDOException $e) {
    echo "<b style='color:red'>Connection Failed:</b> " . $e->getMessage();
}
?>
