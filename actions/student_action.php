<?php
// actions/student_action.php
require_once '../includes/db_conn.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? '';

if ($action === 'get_sections_filtered') {
    $course_id = $_POST['course_id'] ?? 0;
    $year = $_POST['year'] ?? '';
    $stmt = $conn->prepare("SELECT section_id, section_name, adviser FROM sections WHERE course_id = ? AND year_level = ?");
    $stmt->bind_param("is", $course_id, $year);
    $stmt->execute();
    $result = $stmt->get_result();
    $sections = [];
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row;
    }
    echo json_encode($sections);
    $stmt->close();
} elseif ($action === 'submit_enrollment') {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $year_level = $_POST['year_level'];
    $section_id = $_POST['section_id'];
    $academic_year = $_POST['academic_year'];
    
    // Student Personal Info Updates
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $middlename = $_POST['middlename'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $birth_place = $_POST['birth_place'];
    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $guardian_name = $_POST['guardian_name'];

    // Update Student Table
    $updateStmt = $conn->prepare("UPDATE students SET firstname=?, lastname=?, middlename=?, gender=?, birthdate=?, birth_place=?, father_name=?, mother_name=?, guardian_name=? WHERE student_id=?");
    $updateStmt->bind_param("sssssssssi", $firstname, $lastname, $middlename, $gender, $birthdate, $birth_place, $father_name, $mother_name, $guardian_name, $student_id);
    $updateStmt->execute();
    $updateStmt->close();

    // File Upload Handling
    $targetDir = "../uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $reportCardName = time() . "_rc_" . basename($_FILES["report_card"]["name"]);
    $goodMoralName = time() . "_gm_" . basename($_FILES["good_moral"]["name"]);
    
    $reportCardPath = $targetDir . $reportCardName;
    $goodMoralPath = $targetDir . $goodMoralName;

    if (move_uploaded_file($_FILES["report_card"]["tmp_name"], $reportCardPath) && 
        move_uploaded_file($_FILES["good_moral"]["tmp_name"], $goodMoralPath)) {
        
        $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id, section_id, academic_year, year_level, report_card_path, good_moral_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiissss", $student_id, $course_id, $section_id, $academic_year, $year_level, $reportCardName, $goodMoralName);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Enrollment application submitted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to upload documents.']);
    }
}
?>
