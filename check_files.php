<?php
echo "<h1>File Existence Check</h1>";

$files = [
    'index.php',
    '.htaccess',
    'config/db.php',
    'includes/activity_logger.php',
    'modules/login.php',
    'modules/index.php',
    'modules/dashboard.php'
];

echo "<ul>";
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<li style='color:green'>[OK] $file exists.</li>";
    } else {
        echo "<li style='color:red'>[MISSING] $file is NOT found!</li>";
    }
}
echo "</ul>";

echo "<h2>Directory List:</h2>";
$dirs = ['.', 'config', 'includes', 'modules', 'assets'];
foreach ($dirs as $dir) {
    echo "<h3>Content of '$dir':</h3>";
    if (is_dir($dir)) {
        $content = scandir($dir);
        echo "<ul>";
        foreach ($content as $item) {
            if ($item != "." && $item != "..") {
                echo "<li>$item</li>";
            }
        }
        echo "</ul>";
    } else {
        echo "<p style='color:red'>Directory '$dir' does not exist!</p>";
    }
}
?>
