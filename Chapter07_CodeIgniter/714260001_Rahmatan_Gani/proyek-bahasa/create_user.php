<?php
$conn = new mysqli('localhost', 'root', '', 'bahasa');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = 'admin';
$password = password_hash('demo123', PASSWORD_DEFAULT);
$email = 'admin@example.com';
$full_name = 'Administrator';

$stmt = $conn->prepare("INSERT INTO users (username, password, email, full_name, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
$stmt->bind_param("ssss", $username, $password, $email, $full_name);

if ($stmt->execute()) {
    echo "User created successfully";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>