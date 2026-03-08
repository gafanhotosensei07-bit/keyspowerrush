<?php
include("../config/db.php");

$res = $conn->query("SELECT * FROM licenses ORDER BY id DESC");

$rows = [];

while($r = $res->fetch_assoc()){
 $rows[] = $r;
}

echo json_encode($rows);
?>