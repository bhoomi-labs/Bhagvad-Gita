<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "gita";
$port = 3308;

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode(["success" => false, "message" => "Database Error: " . $conn->connect_error]));
}
?>