<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_config.php';

$username = "admin";
$password = "admin123";

// Hash the password securely
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 0. CREATE TABLE IF NOT EXISTS (Auto-fix for missing table)
$create_sql = "CREATE TABLE IF NOT EXISTS admin_login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
)";
if (!$conn->query($create_sql)) {
    die("Error creating table: " . $conn->error);
}

// 1. CLEAR TABLE
$conn->query("TRUNCATE TABLE admin_login");

// 2. INSERT NEW ADMIN
$sql = "INSERT INTO admin_login (username, password) VALUES ('$username', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    echo "<h1>✅ Success!</h1>";
    echo "<p>Admin credentials reset successfully.</p>";

    // VERIFY: Show what is in the table now
    $verify = $conn->query("SELECT * FROM admin_login");
    echo "<h3>Current Users in Database:</h3><ul>";
    while ($row = $verify->fetch_assoc()) {
        echo "<li>User: <strong>" . $row['username'] . "</strong> (ID: " . $row['id'] . ")</li>";
    }
    echo "</ul>";

    echo "<p><a href='login.html'>Go to Login Page</a></p>";
} else {
    echo "Error inserting user: " . $conn->error;
}

$conn->close();
?>