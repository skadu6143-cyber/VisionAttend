<?php
include "db.php";

if(!isset($_POST['date'], $_POST['subject_id'], $_POST['status'])){
    die("Invalid Request");
}

$date = $_POST['date'];
$subject_id = $_POST['subject_id'];

foreach ($_POST['status'] as $student_id => $status) {

    // CHECK EXISTING RECORD
    $check = mysqli_query($conn, "
        SELECT attendance_id 
        FROM attendance 
        WHERE student_id='$student_id' 
        AND subject_id='$subject_id' 
        AND date='$date'
    ");

    if(mysqli_num_rows($check) > 0){
        // UPDATE if already exists
        mysqli_query($conn, "
            UPDATE attendance 
            SET status='$status' 
            WHERE student_id='$student_id' 
            AND subject_id='$subject_id' 
            AND date='$date'
        ");
    } else {
        // INSERT if new
        mysqli_query($conn, "
            INSERT INTO attendance(student_id, subject_id, date, status)
            VALUES('$student_id', '$subject_id', '$date', '$status')
        ");
    }
}

echo "<script>window.location.href='index.php?toast=' + encodeURIComponent('Attendance Saved Successfully');</script>";
?>