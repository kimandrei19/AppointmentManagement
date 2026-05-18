<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['admin_logged_in'])) { die(json_encode(["error" => "Unauthorized"])); }
require 'db_connect.php';
$response = ['stats' => ['today' => 0, 'done' => 0, 'waiting' => 0], 'serving' => null, 'waiting_list' => [], 'done_list' => []];
$statsResult = $conn->query("SELECT status, COUNT(*) as count FROM appointments WHERE DATE(pref_datetime) = CURDATE() OR DATE(created_at) = CURDATE() GROUP BY status");
while($row = $statsResult->fetch_assoc()) {
    $response['stats']['today'] += $row['count'];
    if($row['status'] == 'done') $response['stats']['done'] = $row['count'];
    if(in_array($row['status'], ['pending', 'confirmed'])) $response['stats']['waiting'] += $row['count'];
}
$apptQuery = "SELECT a.id, a.queue_number, p.full_name as name, a.status, DATE_FORMAT(a.pref_datetime, '%h:%i %p') as time,
              (SELECT GROUP_CONCAT(s.name SEPARATOR ', ') FROM appointment_services asrv JOIN services s ON asrv.service_id = s.id WHERE asrv.appointment_id = a.id) as service
              FROM appointments a JOIN patients p ON a.patient_id = p.id 
              WHERE DATE(a.created_at) = CURDATE() ORDER BY a.queue_number ASC";
$apptResult = $conn->query($apptQuery);
if($apptResult) {
    while($row = $apptResult->fetch_assoc()) {
        $item = [
            'id' => $row['id'], 'num' => str_pad($row['queue_number'], 3, '0', STR_PAD_LEFT),
            'name' => $row['name'], 'service' => $row['service'] ?: 'No Service Selected', 'time' => $row['time']
        ];
        if($row['status'] == 'serving') $response['serving'] = $item;
        else if(in_array($row['status'], ['pending', 'confirmed'])) $response['waiting_list'][] = $item;
        else if($row['status'] == 'done') array_unshift($response['done_list'], $item);
    }
}
echo json_encode($response);
$conn->close();
?>