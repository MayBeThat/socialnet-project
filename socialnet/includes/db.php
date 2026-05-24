<?php

$host = "localhost";
$user = "socialuser";
$pass = "123456";
$dbname = "socialnet";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database connected successfully";

?>


