<?php
$host = "localhost";
$user = "root";
$pass = "root"; 
$dbname = "student_app";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("DB connection error: " . $conn->connect_error);
}
?>
