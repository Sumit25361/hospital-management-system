<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Starting Debug...</h1>";

// Check if db_config.php exists
if (!file_exists('db_config.php')) {
    die("❌ Error: db_config.php does not exist! Please create it in the File Manager.");
}

echo "✅ db_config.php found.<br>";

// Try to include it
try {
    include 'db_config.php';
} catch (Throwable $e) {
    die("❌ Error including db_config.php: " . $e->getMessage());
}

// Check connection variable
if (isset($conn)) {
    echo "✅ \$conn variable exists.<br>";

    if ($conn->connect_error) {
        die("❌ Connection to Database failed: " . $conn->connect_error);
    }

    echo "✅ Connected successfully to database!<br>";

    // Test a query
    $sql = "SELECT * FROM patients LIMIT 1";
    $result = $conn->query($sql);

    if ($result) {
        echo "✅ Query successful! Table 'patients' exists.<br>";
    } else {
        echo "❌ Query failed: " . $conn->error . "<br>";
        echo "Did you import the .sql file in phpMyAdmin?";
    }

} else {
    echo "❌ \$conn variable is missing. Check your db_config.php content.";
}
?>