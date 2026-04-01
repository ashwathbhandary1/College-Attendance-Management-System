<?php

$host = "localhost";
$username = "root";
$password = "";   // XAMPP default password is empty
$database = "attendance_db";  // your local database name

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>
