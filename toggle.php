<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data["id"]);

$conn->query("UPDATE licenses 
SET status = IF(status='active','blocked','active')
WHERE id=$id");

echo json_encode(["status"=>"ok"]);
?>