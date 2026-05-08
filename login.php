<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(["success" => false, "message" => "No data provided"]);
    exit();
}

$fayda_id = trim($input['fayda_id']);
$password = $input['password'];

if (empty($fayda_id) || empty($password)) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit();
}

$stmt = $conn->prepare("SELECT id, first_name, last_name, password, role FROM users WHERE fayda_id = ?");
$stmt->bind_param("s", $fayda_id);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fayda_id'] = $fayda_id;
        $_SESSION['role'] = $user['role'];
        
        echo json_encode([
            "success" => true,
            "user" => [
                "id" => $user['id'],
                "name" => $user['first_name'] . " " . $user['last_name'],
                "role" => $user['role'],
                "fayda_id" => $fayda_id,
                "initials" => strtoupper($user['first_name'][0] . $user['last_name'][0])
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid password"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Fayda ID not found"]);
}

$stmt->close();
$conn->close();
?>
