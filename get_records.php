<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$records = [];

// Fetch Births
$res = $conn->query("SELECT *, 'birth' as type FROM births WHERE user_id = $user_id ORDER BY timestamp DESC");
while ($row = $res->fetch_assoc()) {
    $row['primaryName'] = $row['child_name'];
    $row['primaryFayda'] = $row['mother_fayda'];
    $row['id'] = $row['reg_id']; // For frontend consistency
    $records[] = $row;
}

// Fetch Deaths
$res = $conn->query("SELECT *, 'death' as type FROM deaths WHERE user_id = $user_id ORDER BY timestamp DESC");
while ($row = $res->fetch_assoc()) {
    $row['primaryName'] = $row['deceased_name'];
    $row['primaryFayda'] = $row['fayda_id'];
    $row['id'] = $row['reg_id'];
    $records[] = $row;
}

// Fetch Marriages
$res = $conn->query("SELECT *, 'marriage' as type FROM marriages WHERE user_id = $user_id ORDER BY timestamp DESC");
while ($row = $res->fetch_assoc()) {
    $row['primaryName'] = $row['spouse1'] . " & " . $row['spouse2'];
    $row['primaryFayda'] = $row['fayda1'];
    $row['id'] = $row['reg_id'];
    $records[] = $row;
}

// Fetch Divorces
$res = $conn->query("SELECT *, 'divorce' as type FROM divorces WHERE user_id = $user_id ORDER BY timestamp DESC");
while ($row = $res->fetch_assoc()) {
    $row['primaryName'] = $row['party1'] . " & " . $row['party2'];
    $row['primaryFayda'] = $row['fayda1'];
    $row['id'] = $row['reg_id'];
    $records[] = $row;
}

// Sort all records by timestamp DESC
usort($records, function($a, $b) {
    return strtotime($b['timestamp']) - strtotime($a['timestamp']);
});

echo json_encode(["success" => true, "records" => $records]);

$conn->close();
?>
