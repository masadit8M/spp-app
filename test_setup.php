<?php
// Simple test file to verify CodeIgniter setup
echo "<h1>CodeIgniter Setup Test</h1>";

// Test 1: PHP is working
echo "<h2>Test 1: PHP</h2>";
echo "✅ PHP version: " . phpversion() . "<br>";

// Test 2: Database connection
echo "<h2>Test 2: Database Connection</h2>";
try {
    $pdo = new PDO('mysql:host=localhost;dbname=spp_db', 'root', '');
    echo "✅ Database connection successful<br>";
    
    // Test 3: Check if tables exist
    echo "<h2>Test 3: Database Tables</h2>";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "✅ Found " . count($tables) . " tables:<br>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "❌ No tables found. Make sure you imported the database structure.";
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    echo "Make sure:<br>";
    echo "- XAMPP MySQL is running<br>";
    echo "- Database 'spp_db' exists<br>";
    echo "- Username is 'root' and password is empty<br>";
}

// Test 4: File permissions
echo "<h2>Test 4: File Permissions</h2>";
$cache_dir = "application/cache/";
$logs_dir = "application/logs/";

if (is_writable($cache_dir)) {
    echo "✅ Cache directory is writable<br>";
} else {
    echo "❌ Cache directory is not writable<br>";
}

if (is_writable($logs_dir)) {
    echo "✅ Logs directory is writable<br>";
} else {
    echo "❌ Logs directory is not writable<br>";
}

echo "<h2>Next Steps:</h2>";
echo "1. If all tests pass, go to: <a href='http://localhost/spp-app/'>http://localhost/spp-app/</a><br>";
echo "2. If there are errors, check the troubleshooting guide above<br>";
echo "3. Delete this test file after successful setup<br>";
?>
