<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "tangankita_florist";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, email FROM users WHERE email IN ('owner@tangankita.com', 'florist@tangankita.com')";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "FOUND: " . $row["email"] . " (ID: " . $row["id"] . ")\n";
    }
} else {
    echo "NOT FOUND";
}
$conn->close();
?>