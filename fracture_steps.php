<?php
header("Content-Type: application/json");
require_once "db.php";

$result = $mysqli->query("SELECT * FROM fracture_steps ORDER BY step_number ASC");

$steps = [];
while ($row = $result->fetch_assoc()) {
    $steps[] = $row;
}

echo json_encode($steps);
?>
