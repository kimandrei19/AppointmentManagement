<?php
// Ikokonekta natin sa database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mv_masangkay_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Ito ang gusto nating username at password
$username = 'admin';
$password = 'admin123';

// Ie-encrypt natin ang password nang tama gamit ang mismong PHP mo
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Buburahin ang mga lumang laman ng admin table para malinis
$conn->query("TRUNCATE TABLE admins");

// Ise-save ang bagong admin na may tamang encrypted password
$sql = "INSERT INTO admins (username, password) VALUES ('$username', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    echo "<div style='font-family: Arial; padding: 20px; text-align: center;'>";
    echo "<h1 style='color: green;'>SUCCESS! TAMA NA ANG PASSWORD.</h1>";
    echo "<h3>Na-reset na ang admin account.</h3>";
    echo "<p>Username: <b>admin</b></p>";
    echo "<p>Password: <b>admin123</b></p>";
    echo "<br><br>";
    echo "<a href='admin/login.php' style='padding: 10px 20px; background: #0066cc; color: white; text-decoration: none; border-radius: 5px;'>Pumunta na sa Login Page</a>";
    echo "</div>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>