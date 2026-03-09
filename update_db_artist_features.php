<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crm_makeup";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Add 'type' and 'region_id' to artists table
$check = $conn->query("SHOW COLUMNS FROM artists LIKE 'type'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE artists ADD COLUMN type ENUM('in-house', 'outsource') DEFAULT 'outsource' AFTER specialization");
    echo "Added type to artists.<br>";
}

$check = $conn->query("SHOW COLUMNS FROM artists LIKE 'region_id'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE artists ADD COLUMN region_id INT NULL AFTER type");
    echo "Added region_id to artists.<br>";
}

// 2. Create booking_assignments table
$sql = "CREATE TABLE IF NOT EXISTS booking_assignments (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT(11) UNSIGNED NOT NULL,
    artist_id INT(11) UNSIGNED NOT NULL,
    role VARCHAR(100) NULL,
    assigned_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    KEY booking_id (booking_id),
    KEY artist_id (artist_id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table booking_assignments created/exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$conn->close();
?>
