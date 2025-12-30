<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

header("Content-Type: application/json");

// Include DB connection
require_once __DIR__ . "/db.php";

// Validate DB connection
if ($mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$sql = "SELECT id, user_id, contact_name, contact_phone FROM emergency_contacts ORDER BY id DESC";
$result = $mysqli->query($sql);

if (!$result) {
    echo json_encode(["error" => "Query failed"]);
    exit;
}

$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}

echo json_encode([
    "success" => true,
    "contacts" => $contacts
]);
?>
