<?php
header("Content-Type: application/json");
include "db.php";

$res = $conn->query("SELECT * FROM students");
$students = [];
while($row = $res->fetch_assoc()){
    $students[] = $row;
}

echo json_encode($students);
?>
