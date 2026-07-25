<?php
// VisionAttend - Cloud Database Connection
$host = getenv('DB_HOST') ?: 'sql306.infinityfree.com'; // InfinityFree MySQL Host
$user = getenv('DB_USER') ?: 'if0_38000000';           // InfinityFree Username
$pass = getenv('DB_PASS') ?: 'Sakshi1002026';           // InfinityFree Password
$name = getenv('DB_NAME') ?: 'if0_38000000_attendance_db';

// Create connection
$conn = @mysqli_connect($host, $user, $pass, $name);

// Fallback to prevent crash if database is offline
if (!$conn) {
    error_log("Database connection warning: " . mysqli_connect_error());
}
?>
