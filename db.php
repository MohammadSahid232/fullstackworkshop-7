<?php
$host = "localhost";
$user = "np03cs4s250095";
$pass = "i22u2h72YY";
$db   = "np03cs4s250095";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
