<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("i", $data['id']);
$stmt->execute();

echo json_encode(["message" => "Student deleted"]);
?>
