<?php
// Debug form submission
echo "<h1>Form Debug</h1>";

if ($_POST) {
    echo "<h2>POST Data Received:</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Test database connection
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=spp_db", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "<h2>Database Test:</h2>";
        
        // Check if we can insert data
        if (isset($_POST['kredit_date']) && isset($_POST['kredit_branch'])) {
            $stmt = $pdo->prepare("INSERT INTO kredit (kredit_date, kredit_branch, kredit_desc, kredit_value, kredit_input_date, kredit_last_update, user_user_id) VALUES (?, ?, ?, ?, NOW(), NOW(), 1)");
            
            $result = $stmt->execute([
                $_POST['kredit_date'],
                $_POST['kredit_branch'],
                $_POST['kredit_desc'][0] ?? 'Test',
                $_POST['kredit_value'][0] ?? 1000
            ]);
            
            if ($result) {
                echo "<p style='color:green'>✅ Data inserted successfully!</p>";
                echo "<p>Inserted ID: " . $pdo->lastInsertId() . "</p>";
            } else {
                echo "<p style='color:red'>❌ Failed to insert data</p>";
            }
        }
        
        // Show latest entries
        echo "<h3>Latest 5 entries in kredit table:</h3>";
        $stmt = $pdo->query("SELECT * FROM kredit ORDER BY kredit_id DESC LIMIT 5");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($rows as $row) {
            echo "ID: " . $row['kredit_id'] . " | Date: " . $row['kredit_date'] . " | Branch: " . ($row['kredit_branch'] ?? 'NULL') . " | Desc: " . $row['kredit_desc'] . " | Value: " . $row['kredit_value'] . "<br>";
        }
        
    } catch(PDOException $e) {
        echo "<p style='color:red'>Database Error: " . $e->getMessage() . "</p>";
    }
} else {
    // Show the form
    echo "<h2>Test Form:</h2>";
    echo "<form method='post'>";
    echo "<p><label>Date:</label><br><input type='date' name='kredit_date' required></p>";
    echo "<p><label>Branch:</label><br>";
    echo "<select name='kredit_branch' required>";
    echo "<option value=''>Pilih Cabang</option>";
    echo "<option value='Cabang Citandui'>Cabang Citandui</option>";
    echo "<option value='Cabang Raya Langsep'>Cabang Raya Langsep</option>";
    echo "</select></p>";
    echo "<p><label>Description:</label><br><input type='text' name='kredit_desc[]' value='Test Cabang' required></p>";
    echo "<p><label>Value:</label><br><input type='number' name='kredit_value[]' value='100000' required></p>";
    echo "<p><input type='submit' value='Test Submit'></p>";
    echo "</form>";
}
?>

