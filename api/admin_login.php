<?php
session_start();
header('Content-Type: application/json');
require 'db_connect.php';
$data = json_decode(file_get_contents("php://input"));
if (isset($data->username) && isset($data->password)) {
    $username = $conn->real_escape_string($data->username);
    $password = $data->password;
    $sql = "SELECT * FROM admins WHERE username = '$username'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $row['username'];
            echo json_encode(["status" => "success"]);
        } else echo json_encode(["status" => "error", "message" => "Invalid password."]);
    } else echo json_encode(["status" => "error", "message" => "User not found."]);
} else echo json_encode(["status" => "error", "message" => "Incomplete data."]);
$conn->close();
?>