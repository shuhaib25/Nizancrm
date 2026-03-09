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

// Add parent_assignment_id to booking_assignments to track assistants
$check = $conn->query("SHOW COLUMNS FROM booking_assignments LIKE 'parent_assignment_id'");
if ($check->num_rows == 0) {
    if ($conn->query("ALTER TABLE booking_assignments ADD COLUMN parent_assignment_id INT(11) UNSIGNED NULL AFTER role")) {
        echo "Successfully added parent_assignment_id to booking_assignments table.<br>";
    } else {
        echo "Error updating table: " . $conn->error . "<br>";
    }
} else {
    echo "Column parent_assignment_id already exists in booking_assignments.<br>";
}

$conn->close();
?>
