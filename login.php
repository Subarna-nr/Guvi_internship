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

// Redis connection
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];
$password = $data['password'];

// Prepared statement to check user
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $row['password'])) {
        // Generate session token
        $sessionToken = bin2hex(random_bytes(16));

        // Store session in Redis (key = token, value = user id)
        $redis->set($sessionToken, $row['id']);
        $redis->expire($sessionToken, 3600); // 1 hour expiry

        echo json_encode([
            "status" => "success",
            "message" => "Login successful",
            "token" => $sessionToken,
            "username" => $row['username']
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid password"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User not found"]);
}

$stmt->close();
$conn->close();
?>
