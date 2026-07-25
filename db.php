<?php
// VisionAttend - Safe Database Connection
mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$name = getenv('DB_NAME') ?: 'attendance_db';

// Connect gracefully
$conn = @mysqli_connect($host, $user, $pass, $name);
?>
