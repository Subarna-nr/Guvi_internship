<?php
header('Content-Type: application/json');

// MongoDB connection
require 'vendor/autoload.php'; // Ensure you have MongoDB PHP driver installed via Composer
$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->guvi_internship->profiles;

// Redis connection
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);
$token = $data['token']; // session token from localStorage
$action = $data['action']; // "fetch" or "update"

// Validate session token in Redis
$userId = $redis->get($token);
if (!$userId) {
    echo json_encode(["status" => "error", "message" => "Invalid or expired session"]);
    exit();
}

if ($action === "fetch") {
    // Fetch profile from MongoDB
    $profile = $collection->findOne(["user_id" => $userId]);
    if ($profile) {
        echo json_encode([
            "status" => "success",
            "profile" => [
                "username" => $profile['username'],
                "age" => $profile['age'],
                "dob" => $profile['dob'],
                "contact" => $profile['contact']
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Profile not found"]);
    }
} elseif ($action === "update") {
    // Update profile in MongoDB
    $age = $data['age'];
    $dob = $data['dob'];
    $contact = $data['contact'];

    $updateResult = $collection->updateOne(
        ["user_id" => $userId],
        ['$set' => [
            "age" => $age,
            "dob" => $dob,
            "contact" => $contact
        ]],
        ['upsert' => true] // create if not exists
    );

    if ($updateResult->getModifiedCount() > 0 || $updateResult->getUpsertedCount() > 0) {
        echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "No changes made"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action"]);
}
?>
