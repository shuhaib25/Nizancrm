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

// Add artist_role to artists table to distinguish between main artists and assistants
$check = $conn->query("SHOW COLUMNS FROM artists LIKE 'artist_role'");
if ($check->num_rows == 0) {
    if ($conn->query("ALTER TABLE artists ADD COLUMN artist_role ENUM('artist', 'assistant') DEFAULT 'artist' AFTER type")) {
        echo "Successfully added artist_role to artists table.<br>";
    } else {
        echo "Error updating table: " . $conn->error . "<br>";
    }
} else {
    echo "Column artist_role already exists in artists.<br>";
}

$conn->close();
?>
