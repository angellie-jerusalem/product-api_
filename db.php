<?php
$host = "localhost";
$db   = "products_db";
$user = "root";
$pass = "";   

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode([
        "error" => "Connection failed: " . $conn->connect_error
    ]));
}
?>