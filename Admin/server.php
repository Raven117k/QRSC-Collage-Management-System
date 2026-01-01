<?php
$servername = "sql307.infinityfree.com";
$username   = "if0_39237394";
$password   = "Qv91827364"; // replace with your actual password
$database   = "if0_39237394_qrsc_ms";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
