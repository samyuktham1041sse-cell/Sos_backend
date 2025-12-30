<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

require_once __DIR__ . "/db.php"; // Make sure db.php exists

if ($mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Optional filter by user_id
$user_id = $_GET['user_id'] ?? "";

if ($user_id == "") {
    $sql = "SELECT id, user_id, injury_type, image_path, created_at FROM wound_scans ORDER BY created_at DESC";
    $stmt = $mysqli->prepare($sql);
} else {
    $sql = "SELECT id, user_id, injury_type, image_path, created_at FROM wound_scans WHERE user_id=? ORDER BY created_at DESC";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

$scans = [];
while ($row = $result->fetch_assoc()) {
    $scans[] = $row;
}

echo json_encode([
    "success" => true,
    "wound_scans" => $scans
]);

$stmt->close();
$mysqli->close();
?>
