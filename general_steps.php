<?php
header("Content-Type: application/json");
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "sos_appp";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

// Table name
$table = "general_steps";

// ----------------------------
// Fetch single step if requested
// ----------------------------
if (isset($_GET['step'])) {
    $step_num = intval($_GET['step']);
    if ($step_num <= 0) {
        echo json_encode(["error" => "Invalid step number"]);
        exit();
    }

    $stmt = $mysqli->prepare("SELECT * FROM $table WHERE step_number = ?");
    $stmt->bind_param("i", $step_num);
    $stmt->execute();
    $result = $stmt->get_result();
    $step = $result->fetch_assoc();

    if (!$step) {
        echo json_encode(["error" => "Step not found"]);
        exit();
    }

    echo json_encode([
        "status" => "success",
        "step" => $step
    ], JSON_PRETTY_PRINT);
    exit();
}

// ----------------------------
// Fetch all steps (default)
// ----------------------------
$result = $mysqli->query("SELECT * FROM $table ORDER BY step_number ASC");
$steps = [];
while ($row = $result->fetch_assoc()) {
    $steps[] = $row;
}

echo json_encode([
    "status" => "success",
    "total_steps" => count($steps),
    "steps" => $steps
], JSON_PRETTY_PRINT);
exit();
?>
