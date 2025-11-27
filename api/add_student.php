<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("INSERT INTO students (full_name, department, year_level) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $data['full_name'], $data['department'], $data['year']);
$stmt->execute();

echo json_encode(["message" => "Student added"]);
?>
