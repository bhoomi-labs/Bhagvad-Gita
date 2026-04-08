<?php
session_start();
header("Content-Type: application/json");
require 'db_connect.php';

$json = file_get_contents("php://input");
$data = json_decode($json, true);

// CHECK FOR EMAIL, NOT USERNAME
if (isset($data['email']) && isset($data['password'])) {
    $email = $conn->real_escape_string($data['email']);
    $password = $data['password'];

    // QUERY BY EMAIL
    $sql = "SELECT id, username, password FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            echo json_encode(["success" => true, "username" => $row['username']]);
        } else {
            echo json_encode(["success" => false, "message" => "Invalid password."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "No account found with this email."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid input data."]);
}
$conn->close();
?>