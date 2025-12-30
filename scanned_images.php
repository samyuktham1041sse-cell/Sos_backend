<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

require "db.php";  

// -------------------------------------------------------
// CHECK DATABASE
// -------------------------------------------------------
if (!$mysqli || $mysqli->connect_errno) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// -------------------------------------------------------
// CHECK IF FILE IS SENT
// -------------------------------------------------------
if (!isset($_FILES["image"])) {
    echo json_encode(["error" => "No file uploaded"]);
    exit;
}

$image = $_FILES["image"];

// -------------------------------------------------------
// VALIDATE FILE TYPE
// -------------------------------------------------------
$allowedTypes = ["image/jpeg", "image/jpg", "image/png"];

if (!in_array($image["type"], $allowedTypes)) {
    echo json_encode(["error" => "Only JPG, JPEG, PNG are allowed"]);
    exit;
}

// -------------------------------------------------------
// CREATE UPLOAD FOLDER IF NOT EXISTS
// -------------------------------------------------------
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// -------------------------------------------------------
// GENERATE SAFE FILE NAME
// -------------------------------------------------------
$ext = pathinfo($image["name"], PATHINFO_EXTENSION);
$ext = strtolower($ext);

$newFileName = "scan_" . time() . "_" . rand(1000, 9999) . "." . $ext;
$targetPath = $uploadDir . $newFileName;

// -------------------------------------------------------
// MOVE FILE
// -------------------------------------------------------
if (!move_uploaded_file($image["tmp_name"], $targetPath)) {
    echo json_encode(["error" => "File upload failed"]);
    exit;
}

// -------------------------------------------------------
// SAVE INTO DATABASE
// -------------------------------------------------------
$stmt = $mysqli->prepare("INSERT INTO scanned_images (filename, file_path) VALUES (?, ?)");
$stmt->bind_param("ss", $newFileName, $targetPath);
$stmt->execute();

// -------------------------------------------------------
// SUCCESS RESPONSE
// -------------------------------------------------------
echo json_encode([
    "success" => true,
    "message" => "File uploaded successfully",
    "file_name" => $newFileName,
    "file_url" => "http://localhost/sos_appp/" . $targetPath
], JSON_PRETTY_PRINT);

?>
