<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("UPDATE students SET full_name=?, department=?, year_level=? WHERE id=?");
$stmt->bind_param("ssii", $data['full_name'], $data['department'], $data['year'], $data['id']);
$stmt->execute();

echo json_encode(["message" => "Student updated"]);
?>
