<?php
/**
 * Gurukul Wizard - Student Login Processor
 */
require_once __DIR__ . '/guru_db_connect.php';
startSecureSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?section=attendance');
}

$email    = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Please enter your email and password.';
    redirect('index.php?section=attendance');
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM guru_students WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password_hash'])) {
        $_SESSION['student_id']   = $student['student_id'];
        $_SESSION['student_name'] = $student['full_name'];
        $_SESSION['student_code'] = $student['student_code'];
        session_regenerate_id(true);
        redirect('index.php?section=attendance');
    } else {
        $_SESSION['login_error'] = 'Invalid email or password. Please try again.';
        redirect('index.php?section=attendance');
    }
} catch (PDOException $e) {
    error_log("Login Error: " . $e->getMessage());
    $_SESSION['login_error'] = 'Login failed. Please try again.';
    redirect('index.php?section=attendance');
}
