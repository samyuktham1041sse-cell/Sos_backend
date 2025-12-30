<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

// Include database connection
require_once __DIR__ . "/db.php";

// Check DB connection
if ($mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Fetch categories
$sql = "SELECT id, title, icon, description FROM guidance_categories ORDER BY id ASC";
$result = $mysqli->query($sql);

if (!$result) {
    echo json_encode(["error" => "Query failed"]);
    exit;
}

// Prepare data
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Return JSON
echo json_encode([
    "success" => true,
    "categories" => $categories
]);

$mysqli->close();
?>
