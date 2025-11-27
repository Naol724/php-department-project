<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// Check if email exists
$stmt = $conn->prepare("SELECT * FROM accounts WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){
    echo json_encode(["error" => "Email already exists"]);
    exit;
}

// Insert user
$stmt = $conn->prepare("INSERT INTO accounts (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $password);

if($stmt->execute()){
    echo json_encode(["message" => "Registered successfully"]);
}else{
    echo json_encode(["error" => "Registration failed"]);
}
?>
