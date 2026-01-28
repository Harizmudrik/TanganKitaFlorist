<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "tangankita_florist";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fp = fopen('missing_report.txt', 'w');

// Check existing format
fwrite($fp, "--- EXISTING DATA SAMPLE ---\n");
$sql_sample = "SELECT name, image_path FROM custom_elements WHERE image_path IS NOT NULL AND image_path != '' LIMIT 3";
$result_sample = $conn->query($sql_sample);
while ($row = $result_sample->fetch_assoc()) {
    fwrite($fp, "Name: " . $row['name'] . " | Path: " . $row['image_path'] . "\n");
}

fwrite($fp, "\n--- MISSING IMAGES ---\n");
$sql = "SELECT id, name, type FROM custom_elements WHERE image_path IS NULL OR image_path = ''";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fwrite($fp, "ID: " . $row["id"] . " | Name: " . $row["name"] . " | Type: " . $row["type"] . "\n");
    }
} else {
    fwrite($fp, "None found.\n");
}
fclose($fp);
$conn->close();
?>