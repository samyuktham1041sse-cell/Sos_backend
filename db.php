<?php
header("Content-Type: application/json");

// Database credentials
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sos_appp";

// Create MySQLi connection
$mysqli = new mysqli($host, $user, $pass, $db);

// Check connection
if ($mysqli->connect_error) {
    echo json_encode(["error" => $mysqli->connect_error]);
    exit;
}

// Connection successful → do nothing
?>
