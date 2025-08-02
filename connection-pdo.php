<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "login_api"; // Ensure this is the correct database name

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // DO NOT echo anything here. The purpose of this file is just to establish $conn.
} catch (PDOException $e) {
    // If the connection fails, output a JSON error and stop execution.
    // This ensures your Flutter app gets a valid JSON error message.
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "message" => "Database connection failed: " . $e->getMessage()]);
    exit(); // Stop script execution immediately on connection failure
}
// No closing ?> tag is a good practice for pure PHP files.