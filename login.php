<?php
header("Content-Type: application/json");
require_once "db.php";

// Initialize
$email = $password = "";

// Detect request method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $email    = trim($data['email'] ?? '');
    $password = trim($data['password'] ?? '');
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $email    = trim($_GET['email'] ?? '');
    $password = trim($_GET['password'] ?? '');
} else {
    echo json_encode(["error" => "Unsupported request method"]);
    exit;
}

// Validate input
$errors = [];
if (!$email) $errors[] = "Email is required";
if (!$password) $errors[] = "Password is required";

if (!empty($errors)) {
    echo json_encode(["error" => implode(", ", $errors)]);
    exit;
}

// Fetch user by email
$stmt = $mysqli->prepare("SELECT id, name, email, password_hash, phone FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["error" => "Invalid email or password"]);
    $stmt->close();
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// Verify password
if (!password_verify($password, $user['password_hash'])) {
    echo json_encode(["error" => "Invalid email or password"]);
    exit;
}

// Login successful
echo json_encode([
    "status" => "success",
    "user_id" => $user['id'],
    "name" => $user['name'],
    "email" => $user['email'],
    "phone" => $user['phone']
]);

$mysqli->close();
?>
