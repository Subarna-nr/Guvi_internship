<?php
header('Content-Type: application/json');

// Database connection (MySQL)
$host = "localhost";
$user = "root";
$password = ""; // replace with your MySQL password
$dbname = "guvi_internship";

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

// MongoDB connection
require 'vendor/autoload.php'; // Ensure MongoDB PHP driver installed via Composer
$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->guvi_internship->profiles;

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'];
$email = $data['email'];
$password = $data['password'];

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already registered"]);
    exit();
}

// Insert into MySQL (credentials)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashedPassword);

if ($stmt->execute()) {
    $userId = $stmt->insert_id;

    // Insert initial profile into MongoDB
    $collection->insertOne([
        "user_id" => $userId,
        "username" => $username,
        "age" => "",
        "dob" => "",
        "contact" => ""
    ]);

    echo json_encode(["status" => "success", "message" => "Registration successful"]);
} else {
    echo json_encode(["status" => "error", "message" => "Registration failed"]);
}

$stmt->close();
$conn->close();
?>
