<?php
// Test file to check mod_rewrite and routing
echo "<h1>CodeIgniter Routing Test</h1>";

// Test 1: Check if mod_rewrite is available
echo "<h2>Test 1: mod_rewrite Check</h2>";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "✅ mod_rewrite is enabled<br>";
    } else {
        echo "❌ mod_rewrite is NOT enabled<br>";
        echo "You need to enable mod_rewrite in XAMPP<br>";
    }
} else {
    echo "⚠️ Cannot check mod_rewrite status<br>";
}

// Test 2: Check current URL
echo "<h2>Test 2: Current URL Information</h2>";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "PHP_SELF: " . $_SERVER['PHP_SELF'] . "<br>";

// Test 3: Test direct controller access
echo "<h2>Test 3: Direct Controller Access</h2>";
echo "Try these URLs to test routing:<br>";
echo "<ul>";
echo "<li><a href='index.php/manage'>index.php/manage</a></li>";
echo "<li><a href='index.php/manage/auth/login'>index.php/manage/auth/login</a></li>";
echo "<li><a href='manage'>manage (should work with mod_rewrite)</a></li>";
echo "<li><a href='manage/auth/login'>manage/auth/login (should work with mod_rewrite)</a></li>";
echo "</ul>";

// Test 4: Check if .htaccess is being read
echo "<h2>Test 4: .htaccess Check</h2>";
if (file_exists('.htaccess')) {
    echo "✅ .htaccess file exists<br>";
    echo "Content preview:<br>";
    echo "<pre>" . htmlspecialchars(file_get_contents('.htaccess')) . "</pre>";
} else {
    echo "❌ .htaccess file not found<br>";
}

// Test 5: Check file permissions
echo "<h2>Test 5: File Permissions</h2>";
if (is_readable('.htaccess')) {
    echo "✅ .htaccess is readable<br>";
} else {
    echo "❌ .htaccess is not readable<br>";
}

echo "<h2>Next Steps:</h2>";
echo "1. If mod_rewrite is disabled, enable it in XAMPP<br>";
echo "2. If .htaccess is not readable, check file permissions<br>";
echo "3. Try the direct controller URLs above<br>";
echo "4. Check XAMPP error logs for more details<br>";
?>
