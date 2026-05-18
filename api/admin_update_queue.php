<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['admin_logged_in'])) { die(json_encode(["error" => "Unauthorized"])); }
require 'db_connect.php';
$data = json_decode(file_get_contents("php://input"));
if (isset($data->action) && $data->action === 'call_next') {
    $conn->query("UPDATE appointments SET status = 'done' WHERE status = 'serving' AND DATE(created_at) = CURDATE()");
    $nextResult = $conn->query("SELECT id FROM appointments WHERE status IN ('pending', 'confirmed') AND DATE(created_at) = CURDATE() ORDER BY queue_number ASC LIMIT 1");
    if ($nextResult->num_rows > 0) {
        $nextId = $nextResult->fetch_assoc()['id'];
        $conn->query("UPDATE appointments SET status = 'serving' WHERE id = $nextId");
        echo json_encode(["status" => "success", "message" => "Next patient called!"]);
    } else echo json_encode(["status" => "empty", "message" => "Queue is now empty."]);
}
$conn->close();
?>