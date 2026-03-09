<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crm_makeup";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 1. Create blocked_dates table
$sql = "CREATE TABLE IF NOT EXISTS blocked_dates (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL UNIQUE,
    reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) { echo "Table blocked_dates created\n"; } 
else { echo "Error blocked_dates: " . $conn->error . "\n"; }

// 2. Create booking_events table (for multiple dates per booking)
$sql = "CREATE TABLE IF NOT EXISTS booking_events (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT(6) UNSIGNED NOT NULL,
    event_date DATE NOT NULL,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) { echo "Table booking_events created\n"; } 
else { echo "Error booking_events: " . $conn->error . "\n"; }

// 3. Add CRM fields to bookings table
$fieldsToAdd = [
    "ADD location_region VARCHAR(255) DEFAULT NULL",
    "ADD addon_services TEXT DEFAULT NULL",
    "ADD checklist_completed TINYINT(1) DEFAULT 0",
    "ADD forecasted_balance DECIMAL(10, 2) DEFAULT 0.00"
];

foreach ($fieldsToAdd as $field) {
    // Basic check to see if column exists would be better, but 'IGNORE' isn't standard for ADD COLUMN in MySQL.
    // We'll wrap in try-catch logic or just suppress error if it exists.
    // Simple way: Try adding, if fails, it might exist.
    $sql = "ALTER TABLE bookings " . $field;
    if ($conn->query($sql) === TRUE) {
        echo "Field added: $field\n";
    } else {
        echo "Note on field addition (might exist): " . $conn->error . "\n";
    }
}

// 4. Migrate existing booking_date to booking_events
$result = $conn->query("SELECT id, booking_date FROM bookings");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $b_id = $row['id'];
        $b_date = $row['booking_date'];
        
        // Check if event exists
        $check = $conn->query("SELECT * FROM booking_events WHERE booking_id = $b_id AND event_date = '$b_date'");
        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO booking_events (booking_id, event_date) VALUES ($b_id, '$b_date')");
            echo "Migrated date for booking #$b_id\n";
        }
    }
}

$conn->close();
?>
