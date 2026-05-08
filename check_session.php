<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    include 'db.php';
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT id, first_name, last_name, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        echo json_encode([
            "success" => true,
            "user" => [
                "id" => $user['id'],
                "name" => $user['first_name'] . " " . $user['last_name'],
                "role" => $user['role'],
                "initials" => strtoupper($user['first_name'][0] . $user['last_name'][0])
            ]
        ]);
    } else {
        echo json_encode(["success" => false]);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false]);
}
?>
