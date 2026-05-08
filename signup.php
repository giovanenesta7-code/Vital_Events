<?php
include 'db.php';
header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(["success" => false, "message" => "No data provided"]);
    exit();
}

$first_name = trim($input['first_name']);
$last_name  = trim($input['last_name']);
$fayda_id   = trim($input['fayda_id']);
$password   = $input['password'];
$role       = $input['role'];

// Basic validation
if (empty($first_name) || empty($last_name) || empty($fayda_id) || empty($password)) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit();
}

// Check if Fayda ID already exists
$check = $conn->prepare("SELECT id FROM users WHERE fayda_id = ?");
$check->bind_param("s", $fayda_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Fayda ID already registered"]);
    exit();
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, fayda_id, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $first_name, $last_name, $fayda_id, $hashed_password, $role);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Registration successful"]);
} else {
    echo json_encode(["success" => false, "message" => "Database error: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
