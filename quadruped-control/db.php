<?php

$host = "sql111.infinityfree.com";
$user = "if0_42541102";                     // Ex. account username
$pass = "Z0Tgw42541102fGz78H";              // Ex. account password
$dbname = "if0_Hwfe42541q1v0w2_robot";      // Ex. db name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "فشل الاتصال: " . $conn->connect_error]));
}
?>
