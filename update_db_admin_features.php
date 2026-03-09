<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crm_makeup";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 1. Create artists table
$sql = "CREATE TABLE IF NOT EXISTS artists (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    specialization VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) { echo "Table artists created\n"; } 
else { echo "Error artists: " . $conn->error . "\n"; }

// 2. Create regions table
$sql = "CREATE TABLE IF NOT EXISTS regions (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) { echo "Table regions created\n"; } 
else { echo "Error regions: " . $conn->error . "\n"; }

// 3. Create package_region_prices table
$sql = "CREATE TABLE IF NOT EXISTS package_region_prices (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id INT(6) UNSIGNED NOT NULL,
    region_id INT(6) UNSIGNED NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    FOREIGN KEY (region_id) REFERENCES regions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_pkg_region (package_id, region_id)
)";
if ($conn->query($sql) === TRUE) { echo "Table package_region_prices created\n"; } 
else { echo "Error package_region_prices: " . $conn->error . "\n"; }

// Seed default regions if empty
$check = $conn->query("SELECT * FROM regions");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO regions (name) VALUES ('Ernakulam'), ('Kochi'), ('Trivandrum'), ('Calicut')");
    echo "Seeded default regions\n";
}

$conn->close();
?>
