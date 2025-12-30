<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

require "db.php";

// Check DB connection
if (!$mysqli || $mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Table we are using
$table = "cpr_steps";

// ----------------------------
// Get single step if requested
// ----------------------------
if (isset($_GET['step'])) {
    $step = intval($_GET['step']);
    if ($step <= 0) {
        echo json_encode(["error" => "Invalid step number"]);
        exit;
    }

    $stmt = $mysqli->prepare("SELECT * FROM $table WHERE step_number = ? LIMIT 1");
    $stmt->bind_param("i", $step);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["error" => "Step not found"]);
        exit;
    }

    echo json_encode($result->fetch_assoc(), JSON_PRETTY_PRINT);
    exit;
}

// ----------------------------
// Get all steps (default)
// ----------------------------
$result = $mysqli->query("SELECT * FROM $table ORDER BY step_number ASC");

if (!$result) {
    echo json_encode(["error" => $mysqli->error]);
    exit;
}

$steps = [];
while ($row = $result->fetch_assoc()) {
    $steps[] = $row;
}

echo json_encode($steps, JSON_PRETTY_PRINT);
exit;
?>
