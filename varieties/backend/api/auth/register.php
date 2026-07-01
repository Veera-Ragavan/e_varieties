<?php
// Allow React (localhost:3000) to connect
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../../config/db.php';

// Get JSON body from React
$data = json_decode(file_get_contents("php://input"), true);

$name      = trim($data['name'] ?? '');
$email     = trim($data['email'] ?? '');
$password  = $data['password'] ?? '';
$repassword = $data['repassword'] ?? '';

// Basic validation
if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(["message" => "All fields are required"]);
    exit();
}

if ($password !== $repassword) {
    echo json_encode(["message" => "Passwords do not match"]);
    exit();
}

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["message" => "Email already registered"]);
    exit();
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert into DB
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode(["message" => "Registration successful"]);
} else {
    echo json_encode(["message" => "Registration failed: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>