<?php
require_once "../db_connect.php";
require_once "../sms/send_sms.php";


if (!isset($_POST['status']) || empty($_POST['status'])) {
    die("No attendance data received");
}


if (!isset($_POST['class'])) {
    die("Class not received");
}

$class = $_POST['class'];
$date  = date("Y-m-d");

foreach ($_POST['status'] as $student_id => $status) {

    
    $insert = mysqli_query($conn,
        "INSERT INTO attendance (student_id, date, status, class)
         VALUES ('$student_id', '$date', '$status', '$class')"
    );

    
    if (!$insert) {
        continue;
    }

    
    if ($status === "Absent") {

        $studentQuery = mysqli_query(
            $conn,
            "SELECT name, parent_mobile FROM student WHERE student_id='$student_id'"
        );

        if ($studentQuery && mysqli_num_rows($studentQuery) > 0) {

            $row = mysqli_fetch_assoc($studentQuery);
            $mobile = trim($row['parent_mobile']);

            
            if (preg_match('/^[6-9][0-9]{9}$/', $mobile)) {

                $message = "Dear Parent, your child ".$row['name'].
           " was absent on ".$date.
           ". - Shankarnaraya College";


                
                sendSMS($mobile, $message);
            }
        }
    }
}

echo "Attendance saved successfully. SMS sent for absentees.";
?>
