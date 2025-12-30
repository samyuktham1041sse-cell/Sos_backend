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

// Query logs
if ($user_id == "") {
    $sql = "SELECT id, user_id, result, image_path, created_at FROM scanner_logs ORDER BY created_at DESC";
    $stmt = $mysqli->prepare($sql);
} else {
    $sql = "SELECT id, user_id, result, image_path, created_at FROM scanner_logs WHERE user_id=? ORDER BY created_at DESC";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

$logs = [];
while ($row = $result->fetch_assoc()) {
    $logs[] = $row;
}

echo json_encode([
    "success" => true,
    "scanner_logs" => $logs
]);

$stmt->close();
$mysqli->close();
?>
