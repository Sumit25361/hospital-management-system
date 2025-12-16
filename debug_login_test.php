<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_config.php';

echo "<h1>Login Debugger</h1>";

$test_username = "admin";
$test_password = "admin123";

echo "Testing specific credentials:<br>";
echo "Username: <strong>$test_username</strong><br>";
echo "Password: <strong>$test_password</strong><br><hr>";

// 1. Check Database Connection
if ($conn->connect_error) {
    die("❌ Connection Failed: " . $conn->connect_error);
}
echo "✅ Database Connection OK.<br>";

// 2. Search for User
echo "🔍 Searching for user '$test_username' in table 'admin_login'...<br>";

// AUTO-FIX: Check if table even exists
$table_check = $conn->query("SHOW TABLES LIKE 'admin_login'");
if ($table_check->num_rows == 0) {
    echo "⚠️ Table 'admin_login' NOT FOUND. Creating it now...<br>";
    $conn->query("CREATE TABLE admin_login (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL, password VARCHAR(255) NOT NULL)");
    echo "✅ Table created.<br>";
}

$sql = "SELECT * FROM admin_login WHERE username = '$test_username'";
$result = $conn->query($sql);

if (!$result) {
    die("❌ Query Failed: " . $conn->error);
}

if ($result->num_rows == 0) {
    echo "❌ User '$test_username' NOT FOUND. <br>";
    echo "⚠️ Auto-fixing: Creating user 'admin' now...<br>";

    $new_pass = password_hash($test_password, PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admin_login (username, password) VALUES ('$test_username', '$new_pass')");

    echo "✅ User 'admin' created successfully.<br>";
    // Re-query
    $result = $conn->query($sql);
}

// Proceed to verify
$user = $result->fetch_assoc();
echo "✅ User '$test_username' FOUND in database.<br>";

// 3. Verify Password
echo "🔐 Verifying password...<br>";
if (password_verify($test_password, $user['password'])) {
    echo "<h1>✅ LOGIN SYSTEM IS WORKING!</h1>";
    echo "<h3>You can now go to <a href='login.html'>login.html</a> and sign in.</h3>";
} else {
    echo "<h1>❌ FAILED! Password Mismatch.</h1>";
    echo "Updating password to 'admin123' now...<br>";
    $new_pass = password_hash($test_password, PASSWORD_DEFAULT);
    $conn->query("UPDATE admin_login SET password = '$new_pass' WHERE username = '$test_username'");
    echo "✅ Password updated. Refresh this page to verify.";
}
?>