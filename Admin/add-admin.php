<?php
include 'conn.php';

$username = 'admin';
$email = 'admin@gmail.com';
$password = password_hash('admin@123', PASSWORD_BCRYPT); // secure hashing

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $password);

if ($stmt->execute()) {
    echo "Admin created";
} else {
    echo "Error: " . $stmt->error;
}
?>
