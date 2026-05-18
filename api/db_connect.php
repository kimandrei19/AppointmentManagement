<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mv_masangkay_db";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) { die(json_encode(["status" => "error", "message" => "Database Connection Failed"])); }
date_default_timezone_set('Asia/Manila');
?>