<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crm_makeup";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$fields = [
    "ADD travel_time VARCHAR(100) DEFAULT NULL",
    "ADD required_room VARCHAR(100) DEFAULT NULL",
    "ADD mode_of_travel VARCHAR(100) DEFAULT NULL",
    "ADD outfit_details VARCHAR(255) DEFAULT NULL",
    "ADD staff_needs TEXT DEFAULT NULL",
    "ADD location_map_url TEXT DEFAULT NULL",
    "ADD start_time VARCHAR(20) DEFAULT NULL",
    "ADD completion_time VARCHAR(20) DEFAULT NULL",
    "ADD secondary_phone VARCHAR(50) DEFAULT NULL",
    "ADD poc_name VARCHAR(100) DEFAULT NULL",
    "ADD travel_driver VARCHAR(100) DEFAULT NULL",
    "ADD capture_staff VARCHAR(100) DEFAULT NULL",
    "ADD crm_remarks TEXT DEFAULT NULL",
    "ADD content_required TINYINT(1) DEFAULT 0"
];

foreach ($fields as $field) {
    $sql = "ALTER TABLE bookings " . $field;
    if ($conn->query($sql) === TRUE) {
        echo "Field added: $field\n";
    } else {
        echo "Note (Schema Update): " . $conn->error . "\n";
    }
}

$conn->close();
?>
