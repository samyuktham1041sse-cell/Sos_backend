<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

require_once __DIR__ . "/db.php";

if ($mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$user_id = $_GET['user_id'] ?? "";

// Query SOS alerts
if ($user_id == "") {
    $sql = "SELECT id, user_id, latitude, longitude, sent_at FROM sos_alerts ORDER BY sent_at DESC";
    $stmt = $mysqli->prepare($sql);
} else {
    $sql = "SELECT id, user_id, latitude, longitude, sent_at FROM sos_alerts WHERE user_id=? ORDER BY sent_at DESC";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

$alerts = [];
while ($row = $result->fetch_assoc()) {
    $alerts[] = $row;
}

echo json_encode([
    "success" => true,
    "sos_alerts" => $alerts
]);

$stmt->close();
$mysqli->close();
?>
