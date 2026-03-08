<?php
$host = "localhost";
$user = "SEU_USUARIO_DB";
$pass = "SUA_SENHA_DB";
$db   = "SEU_BANCO_DB";

$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
  die("DB Error");
}
?>