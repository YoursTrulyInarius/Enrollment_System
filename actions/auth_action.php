<?php
// actions/auth_action.php
require_once '../includes/db_conn.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all fields.']);
        exit();
    }

    $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username); // $username here can be either email or username
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $redirect = ($user['role'] === 'Admin') ? 'admin/dashboard.php' : 'student/status.php';
            echo json_encode(['status' => 'success', 'message' => 'Login successful!', 'redirect' => $redirect]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
    }
    $stmt->close();
} elseif ($action === 'register') {
    // Process Registration
    $email = trim($_POST['email'] ?? '');

    // 1. Check if username or email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username or Email already taken.']);
        exit();
    }
    $stmt->close();

    // 2. Insert into users table
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'Student')");
        $stmt->bind_param("sss", $username, $email, $password);
        $stmt->execute();
        $user_id = $conn->insert_id;
        $stmt->close();

        // 3. Insert into students table
        $stmt = $conn->prepare("INSERT INTO students (user_id, firstname, lastname, middlename, gender, birthdate, address, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssss", $user_id, $firstname, $lastname, $middlename, $gender, $birthdate, $address, $contact);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Registration successful! You can now log in.']);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Registration failed: ' . $e->getMessage()]);
    }
} elseif ($action === 'check_username') {
    $username = trim($_POST['username'] ?? '');
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;
    echo json_encode(['exists' => $exists]);
    $stmt->close();
}
?>
