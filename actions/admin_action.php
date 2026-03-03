<?php
// actions/admin_action.php
require_once '../includes/db_conn.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? '';

if ($action === 'get_dashboard_stats') {
    // 1. Total Enrolled
    $totalEnrolled = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE status = 'Approved'")->fetch_assoc()['count'];
    $pendingApps = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE status = 'Pending'")->fetch_assoc()['count'];
    $totalCourses = $conn->query("SELECT COUNT(*) as count FROM courses")->fetch_assoc()['count'];

    // Chart Data: Enrollment per Course
    $chartResult = $conn->query("SELECT c.course_code, COUNT(e.enrollment_id) as count 
                                 FROM courses c 
                                 LEFT JOIN enrollments e ON c.course_id = e.course_id 
                                 GROUP BY c.course_id");
    $labels = [];
    $counts = [];
    while ($row = $chartResult->fetch_assoc()) {
        $labels[] = $row['course_code'];
        $counts[] = $row['count'];
    }

    echo json_encode([
        'totalEnrolled' => $totalEnrolled,
        'pendingApps' => $pendingApps,
        'totalCourses' => $totalCourses,
        'chartData' => [
            'labels' => $labels,
            'counts' => $counts
        ]
    ]);
} elseif ($action === 'add_section') {
    $course_id = $_POST['course_id'] ?? 0;
    $name = trim($_POST['section_name'] ?? '');
    $year = $_POST['year_level'] ?? '';
    $adviser = trim($_POST['adviser'] ?? '');

    $stmt = $conn->prepare("INSERT INTO sections (course_id, section_name, year_level, adviser) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $course_id, $name, $year, $adviser);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Section added successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add section.']);
    }
    $stmt->close();
} elseif ($action === 'get_sections') {
    $result = $conn->query("SELECT s.*, c.course_code FROM sections s JOIN courses c ON s.course_id = c.course_id ORDER BY c.course_code, s.year_level, s.section_name");
    $sections = [];
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row;
    }
    echo json_encode($sections);
} elseif ($action === 'delete_section') {
    $id = $_POST['id'] ?? 0;
    $stmt = $conn->prepare("DELETE FROM sections WHERE section_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Section deleted successfully.']);
    }
    $stmt->close();
} elseif ($action === 'add_subject') {
    $course_id = $_POST['course_id'] ?? 0;
    $code = trim($_POST['subject_code'] ?? '');
    $name = trim($_POST['subject_name'] ?? '');
    $year = $_POST['year_level'] ?? '';

    $stmt = $conn->prepare("INSERT INTO subjects (course_id, subject_code, subject_name, year_level) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $course_id, $code, $name, $year);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Subject added successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add subject.']);
    }
    $stmt->close();
} elseif ($action === 'get_subjects') {
    $result = $conn->query("SELECT s.*, c.course_code FROM subjects s JOIN courses c ON s.course_id = c.course_id ORDER BY c.course_code, s.year_level, s.subject_name");
    $subjects = [];
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
    echo json_encode($subjects);
} elseif ($action === 'delete_subject') {
    $id = $_POST['id'] ?? 0;
    $stmt = $conn->prepare("DELETE FROM subjects WHERE subject_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Subject deleted successfully.']);
    }
    $stmt->close();
    $stmt->close();
} elseif ($action === 'add_course') {
    $code = strtoupper(trim($_POST['course_code'] ?? ''));
    $name = trim($_POST['course_name'] ?? '');
    $category = $_POST['category'] ?? '';

    $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name, category) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $code, $name, $category);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Course added successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add course.']);
    }
    $stmt->close();
} elseif ($action === 'get_courses') {
    $result = $conn->query("SELECT * FROM courses ORDER BY category, course_code");
    $courses = [];
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    echo json_encode($courses);
} elseif ($action === 'delete_course') {
    $id = $_POST['id'] ?? 0;
    $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Course deleted successfully.']);
    }
    $stmt->close();
} elseif ($action === 'get_enrollees') {
    $status = $_POST['status'] ?? 'All';
    $query = "SELECT e.*, s.firstname, s.lastname, sec.section_name, c.course_code 
              FROM enrollments e 
              JOIN students s ON e.student_id = s.student_id 
              LEFT JOIN sections sec ON e.section_id = sec.section_id
              JOIN courses c ON e.course_id = c.course_id";
    
    if ($status !== 'All') {
        $query .= " WHERE e.status = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $status);
    } else {
        $stmt = $conn->prepare($query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $enrollees = [];
    while ($row = $result->fetch_assoc()) {
        $enrollees[] = $row;
    }
    echo json_encode($enrollees);
    $stmt->close();
} elseif ($action === 'view_enrollee_details') {
    $id = $_POST['id'] ?? 0;
    $stmt = $conn->prepare("SELECT e.*, s.*, sec.section_name, c.course_name, c.course_code 
                            FROM enrollments e 
                            JOIN students s ON e.student_id = s.student_id 
                            LEFT JOIN sections sec ON e.section_id = sec.section_id 
                            JOIN courses c ON e.course_id = c.course_id
                            WHERE e.enrollment_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_assoc());
    $stmt->close();
} elseif ($action === 'update_enrollment_status') {
    $id = $_POST['id'] ?? 0;
    $status = $_POST['status'] ?? '';
    
    // Fetch student email before updating
    $stmt = $conn->prepare("SELECT s.firstname, u.username as email FROM enrollments e JOIN students s ON e.student_id = s.student_id JOIN users u ON s.user_id = u.id WHERE e.enrollment_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $stmt = $conn->prepare("UPDATE enrollments SET status = ? WHERE enrollment_id = ?");
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        require_once '../includes/mail_helper.php';
        sendStatusEmail($student['email'], $student['firstname'], $status);
        echo json_encode(['status' => 'success', 'message' => 'Status updated and email sent.']);
    }
    $stmt->close();
}
?>
