<?php
// Simple database test to check branch columns
echo "<h1>Database Branch Column Test</h1>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=spp_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Checking kredit table:</h2>";
    $stmt = $pdo->query("DESCRIBE kredit");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Columns in kredit table:</h3>";
    foreach ($columns as $col) {
        echo "Column: " . $col['Field'] . " - Type: " . $col['Type'] . "<br>";
    }
    
    echo "<h3>Sample data from kredit table:</h3>";
    $stmt = $pdo->query("SELECT kredit_id, kredit_date, kredit_branch, kredit_desc, kredit_value FROM kredit LIMIT 5");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($rows)) {
        echo "No data found in kredit table<br>";
    } else {
        foreach ($rows as $row) {
            echo "ID: " . $row['kredit_id'] . " | Date: " . $row['kredit_date'] . " | Branch: " . ($row['kredit_branch'] ?? 'NULL') . " | Desc: " . $row['kredit_desc'] . " | Value: " . $row['kredit_value'] . "<br>";
        }
    }
    
    echo "<h2>Checking debit table:</h2>";
    $stmt = $pdo->query("DESCRIBE debit");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Columns in debit table:</h3>";
    foreach ($columns as $col) {
        echo "Column: " . $col['Field'] . " - Type: " . $col['Type'] . "<br>";
    }
    
    echo "<h3>Sample data from debit table:</h3>";
    $stmt = $pdo->query("SELECT debit_id, debit_date, debit_branch, debit_desc, debit_value FROM debit LIMIT 5");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($rows)) {
        echo "No data found in debit table<br>";
    } else {
        foreach ($rows as $row) {
            echo "ID: " . $row['debit_id'] . " | Date: " . $row['debit_date'] . " | Branch: " . ($row['debit_branch'] ?? 'NULL') . " | Desc: " . $row['debit_desc'] . " | Value: " . $row['debit_value'] . "<br>";
        }
    }
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
