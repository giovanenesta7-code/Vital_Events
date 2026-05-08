<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(["success" => false, "message" => "No data provided"]);
    exit();
}

$type = $input['type'];
$user_id = $_SESSION['user_id'];
$reg_id = $input['id'];

switch ($type) {
    case 'birth':
        $stmt = $conn->prepare("INSERT INTO births (reg_id, user_id, child_name, child_name_am, sex, dob, tob, region, birth_type, mother_name, mother_fayda, father_name, father_fayda, hospital, fac_type, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissssssssssssss", 
            $reg_id, $user_id, $input['childName'], $input['childNameAm'], $input['sex'], $input['dob'], $input['tob'], 
            $input['region'], $input['birthType'], $input['motherName'], $input['motherFayda'], $input['fatherName'], 
            $input['fatherFayda'], $input['hospital'], $input['facType'], $input['notes']
        );
        break;

    case 'death':
        $stmt = $conn->prepare("INSERT INTO deaths (reg_id, user_id, deceased_name, fayda_id, sex, dob, dod, place, region, cause, marital, informant_name, informant_fayda) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssssssssss", 
            $reg_id, $user_id, $input['deceasedName'], $input['fayda'], $input['sex'], $input['dob'], $input['dod'], 
            $input['place'], $input['region'], $input['cause'], $input['marital'], $input['informantName'], $input['informantFayda']
        );
        break;

    case 'marriage':
        $stmt = $conn->prepare("INSERT INTO marriages (reg_id, user_id, spouse1, fayda1, dob1, spouse2, fayda2, dob2, marriage_date, marriage_type, venue, officiant, witness1, witness2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissssssssssss", 
            $reg_id, $user_id, $input['spouse1'], $input['fayda1'], $input['dob1'], $input['spouse2'], $input['fayda2'], 
            $input['dob2'], $input['marriageDate'], $input['marriageType'], $input['venue'], $input['officiant'], 
            $input['witness1'], $input['witness2']
        );
        break;

    case 'divorce':
        $stmt = $conn->prepare("INSERT INTO divorces (reg_id, user_id, party1, fayda1, party2, fayda2, court, case_no, decree_date, marriage_date, divorce_type, grounds) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissssssssss", 
            $reg_id, $user_id, $input['party1'], $input['fayda1'], $input['party2'], $input['fayda2'], $input['court'], 
            $input['caseNo'], $input['decreeDate'], $input['marriageDate'], $input['divorceType'], $input['grounds']
        );
        break;

    default:
        echo json_encode(["success" => false, "message" => "Invalid event type"]);
        exit();
}

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Event recorded successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
