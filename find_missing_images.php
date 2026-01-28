<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "tangankita_florist";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, type, image_path FROM custom_elements WHERE image_path IS NULL OR image_path = ''";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Elements with missing images:\n";
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Name: " . $row["name"] . " - Type: " . $row["type"] . "\n";
    }
} else {
    echo "No elements with missing images found (checking for broken links next...)\n";

    // Check for broken links
    $sql_all = "SELECT id, name, type, image_path FROM custom_elements WHERE image_path IS NOT NULL AND image_path != ''";
    $result_all = $conn->query($sql_all);
    if ($result_all->num_rows > 0) {
        while ($row = $result_all->fetch_assoc()) {
            $path = 'public/elements/' . $row['image_path'];
            // Note: Script is running in root, so relative path should be checked against public/elements
            // But image_path might store 'elements/filename.jpg' or just 'filename.jpg'. 
            // Let's print one to see.
            echo "DEBUG: Checking " . $row['image_path'] . "\n";
        }
    }
}
$conn->close();
?>