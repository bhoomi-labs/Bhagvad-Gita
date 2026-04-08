<?php
header("Content-Type: application/json");
require 'db_connect.php';

$json = file_get_contents("php://input");
$data = json_decode($json, true);

if (!isset($data['username'], $data['email'], $data['password'], $data['confirm_password'])) {
    echo json_encode(["success" => false, "message" => "Please fill in all fields."]);
    exit();
}

$username = $conn->real_escape_string($data['username']);
$email = $conn->real_escape_string($data['email']);
$password = $data['password'];
$confirm = $data['confirm_password'];

// 1. Backend Password Match Check
if ($password !== $confirm) {
    echo json_encode(["success" => false, "message" => "Passwords do not match."]);
    exit();
}

// 2. Check if Username OR Email already exists
$check = $conn->query("SELECT id FROM users WHERE username = '$username' OR email = '$email'");
if ($check->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Username or Email already exists."]);
} else {
    // 3. Hash and Insert
    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_pass')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Registration successful! Please login."]);
    } else {
        echo json_encode(["success" => false, "message" => "Database Error: " . $conn->error]);
    }
}
$conn->close();
?>