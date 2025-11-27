<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$password = $data['password'];

$stmt = $conn->prepare("SELECT * FROM accounts WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows === 1){
    $user = $res->fetch_assoc();
    if(password_verify($password, $user['password'])){
        unset($user['password']); // Remove password before sending
        echo json_encode(["status" => true, "user" => $user]);
    } else {
        echo json_encode(["status" => false, "error" => "Incorrect password"]);
    }
} else {
    echo json_encode(["status" => false, "error" => "User not found"]);
}
?>
