<?php
header("Content-Type: application/json");
require_once "db.php"; // Your db.php file for MySQLi connection

// Initialize
$name = $email = $password = $phone = "";

// Detect request method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $name     = trim($data['name'] ?? '');
    $email    = trim($data['email'] ?? '');
    $password = trim($data['password'] ?? '');
    $phone    = trim($data['phone'] ?? '');
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $name     = trim($_GET['name'] ?? '');
    $email    = trim($_GET['email'] ?? '');
    $password = trim($_GET['password'] ?? '');
    $phone    = trim($_GET['phone'] ?? '');
} else {
    echo json_encode(["error" => "Unsupported request method"]);
    exit;
}

// Validate required fields
$errors = [];
if (!$name) $errors[] = "Name is required";
if (!$email) $errors[] = "Email is required";
if (!$password) $errors[] = "Password is required";

if (!empty($errors)) {
    echo json_encode(["error" => implode(", ", $errors)]);
    exit;
}

// Check if email already exists
$stmt = $mysqli->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(["error" => "Email already registered"]);
    $stmt->close();
    exit;
}
$stmt->close();

// Hash password
$password_hash = password_hash($password, PASSWORD_BCRYPT);

// Insert new user
$stmt = $mysqli->prepare("INSERT INTO users (name, email, password_hash, phone) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $password_hash, $phone);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "user_id" => $stmt->insert_id,
        "message" => "User registered successfully"
    ]);
} else {
    echo json_encode(["error" => "Failed to register user"]);
}

$stmt->close();
$mysqli->close();
?>
