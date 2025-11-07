<?php
// Database connection settings
$host = "localhost";        // ✅ No :8080 (Apache port ≠ MySQL port)
$user = "root";             // ✅ Default XAMPP username
$pass = "";                 // ✅ Default XAMPP password (empty)
$dbname = "registration_db"; // ✅ Your database name

// ✅ In case MySQL is on a different port (optional test)
$port = 3306;  // Default MySQL port in XAMPP

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
}

// ✅ Set charset
if (!$conn->set_charset("utf8mb4")) {
    die("Error loading character set utf8mb4: " . $conn->error);
}

// ✅ Optional debug message (turn off before hosting)
// echo "✅ DB connected successfully!";
?>
