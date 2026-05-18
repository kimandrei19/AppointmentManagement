<?php
header('Content-Type: application/json');
require 'db_connect.php';
$data = json_decode(file_get_contents("php://input"));
if(isset($data->patient)) {
    $p = $data->patient;
    $mobile = $conn->real_escape_string($p->mobile);
    $name = $conn->real_escape_string($p->name);
    $dob = $conn->real_escape_string($p->dob);
    $sex = $conn->real_escape_string($p->sex);
    $company = $conn->real_escape_string($p->company);
    $datetime = $conn->real_escape_string($data->datetime);
    $check = $conn->query("SELECT id FROM patients WHERE mobile = '$mobile'");
    if($check->num_rows > 0) {
        $patient_id = $check->fetch_assoc()['id'];
        $conn->query("UPDATE patients SET full_name='$name', dob='$dob', sex='$sex', company='$company' WHERE id=$patient_id");
    } else {
        $conn->query("INSERT INTO patients (full_name, mobile, dob, sex, company) VALUES ('$name', '$mobile', '$dob', '$sex', '$company')");
        $patient_id = $conn->insert_id;
    }
    $q_check = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE DATE(created_at) = CURDATE()");
    $queue_num = $q_check->fetch_assoc()['count'] + 1;
    $sql = "INSERT INTO appointments (patient_id, queue_number, pref_datetime, status) VALUES ($patient_id, $queue_num, '$datetime', 'confirmed')";
    if($conn->query($sql)) {
        $appt_id = $conn->insert_id;
        foreach($data->service_ids as $sid) {
            $sid = (int)$sid;
            $conn->query("INSERT INTO appointment_services (appointment_id, service_id) VALUES ($appt_id, $sid)");
        }
        echo json_encode(["status" => "success", "queue_number" => $queue_num]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save appointment."]);
    }
}
$conn->close();
?>