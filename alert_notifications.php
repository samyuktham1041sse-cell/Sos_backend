<?php
// Enable errors (for debugging)
error_reporting(E_ALL);
ini_set("display_errors", 1);

header("Content-Type: application/json");

// Include database connection
require_once __DIR__ . "/db.php";

// Check DB connection
if ($mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Fetch all alert notifications
$sql = "SELECT id, alert_id, contact_id, status FROM alert_notifications ORDER BY id DESC";
$result = $mysqli->query($sql);

// If query error
if (!$result) {
    echo json_encode(["error" => "Query failed"]);
    exit;
}

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

echo json_encode([
    "success" => true,
    "notifications" => $notifications
]);
?>
