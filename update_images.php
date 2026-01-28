<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "tangankita_florist";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$updates = [
    'Orange' => 'orange-swatch.png',
    'Hitam' => 'black-swatch.png',
    'Hijau' => 'green-swatch.png',
    'Ungu' => 'purple-swatch.png',
];

foreach ($updates as $name => $image) {
    $sql = "UPDATE custom_elements SET image_path = '$image' WHERE name = '$name'";
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo "Updated '$name' to '$image'\n";
        } else {
            echo "No record found or unchanged for '$name'\n";
        }
    } else {
        echo "Error updating record: " . $conn->error . "\n";
    }
}

$conn->close();
?>