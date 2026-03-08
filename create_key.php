<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

$email = $conn->real_escape_string($data["email"]);
$key   = $conn->real_escape_string($data["key"]);

$conn->query("INSERT INTO licenses(email,license_key,status) VALUES('$email','$key','active')");

echo json_encode(["status"=>"ok"]);
?>