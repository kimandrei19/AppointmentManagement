<?php
header('Content-Type: application/json');
require 'db_connect.php';
$result = $conn->query("SELECT * FROM services");
$services = [];
while($row = $result->fetch_assoc()) { $services[] = $row; }
echo json_encode($services);
$conn->close();
?>