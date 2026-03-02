<?php
/**
 * Gurukul Wizard - Registration Form Processor
 * Handles student enrollment form submission
 */
require_once __DIR__ . '/guru_db_connect.php';
startSecureSession();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?section=enrollment');
}

// ============================================================
// COLLECT & SANITIZE INPUT
// ============================================================
$fullName       = sanitize($_POST['full_name'] ?? '');
$email          = strtolower(trim($_POST['email'] ?? ''));
$phone          = preg_replace('/\D/', '', $_POST['phone'] ?? '');
$whatsapp       = preg_replace('/\D/', '', $_POST['whatsapp'] ?? '');
$dob            = sanitize($_POST['date_of_birth'] ?? '');
$gender         = sanitize($_POST['gender'] ?? '');
$education      = sanitize($_POST['education'] ?? '');
$occupation     = sanitize($_POST['occupation'] ?? '');
$city           = sanitize($_POST['city'] ?? '');
$state          = sanitize($_POST['state'] ?? '');
$expLevel       = sanitize($_POST['experience_level'] ?? '');
$pythonKnow     = sanitize($_POST['python_knowledge'] ?? 'None');
$mathBg         = sanitize($_POST['math_background'] ?? 'Basic');
$motivation     = sanitize($_POST['motivation'] ?? '');
$howHeard       = sanitize($_POST['how_heard'] ?? '');
$programId      = (int)($_POST['program_id'] ?? PROGRAM_ID);
$password       = $_POST['password'] ?? '';
$confirmPass    = $_POST['confirm_password'] ?? '';
$agreeTerms     = isset($_POST['agree_terms']) && $_POST['agree_terms'] == '1';

// ============================================================
// VALIDATION
// ============================================================
$errors = [];

if (empty($fullName) || strlen($fullName) < 3) {
    $errors[] = 'Full name must be at least 3 characters.';
}

if (!isValidEmail($email)) {
    $errors[] = 'Please enter a valid email address.';
}

if (!isValidPhone($phone)) {
    $errors[] = 'Please enter a valid 10-digit Indian mobile number.';
}

if (empty($education)) {
    $errors[] = 'Please select your education level.';
}

if (empty($city)) {
    $errors[] = 'Please enter your city.';
}

if (empty($expLevel)) {
    $errors[] = 'Please select your ML experience level.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}

if ($password !== $confirmPass) {
    $errors[] = 'Passwords do not match.';
}

if (!$agreeTerms) {
    $errors[] = 'You must agree to the Terms & Conditions.';
}

// Check if email already registered
if (empty($errors) && isEmailRegistered($email)) {
    $errors[] = 'This email address is already registered. Please use a different email or contact us.';
}

// ============================================================
// HANDLE ERRORS
// ============================================================
if (!empty($errors)) {
    $_SESSION['enroll_error'] = implode(' | ', $errors);
    // Store form data for repopulation
    $_SESSION['form_data'] = $_POST;
    redirect('index.php?section=enrollment');
}

// ============================================================
// INSERT STUDENT RECORD
// ============================================================
try {
    $pdo = getDBConnection();

    $studentCode  = generateStudentCode();
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("
        INSERT INTO guru_students (
            student_code, full_name, email, phone, whatsapp,
            date_of_birth, gender, education, occupation,
            city, state, country,
            experience_level, python_knowledge, math_background,
            motivation, how_heard, program_id,
            enrollment_status, password_hash
        ) VALUES (
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, 'India',
            ?, ?, ?,
            ?, ?, ?,
            'Pending', ?
        )
    ");

    $stmt->execute([
        $studentCode, $fullName, $email, $phone, $whatsapp ?: $phone,
        $dob ?: null, $gender, $education, $occupation,
        $city, $state,
        $expLevel, $pythonKnow, $mathBg,
        $motivation, $howHeard, $programId,
        $passwordHash
    ]);

    $studentId = $pdo->lastInsertId();

    // ============================================================
    // CREATE WELCOME NOTIFICATION
    // ============================================================
    $notifStmt = $pdo->prepare("
        INSERT INTO guru_notifications (student_id, title, message, type)
        VALUES (?, ?, ?, 'Info')
    ");
    $notifStmt->execute([
        $studentId,
        'Welcome to Gurukul Wizard ML Hack!',
        "Dear $fullName, your enrollment application for ML Hack (FEB2601) has been received. Please complete your payment to confirm your seat. Your student code is: $studentCode"
    ]);

    // ============================================================
    // SET SESSION & REDIRECT
    // ============================================================
    $_SESSION['student_id']   = $studentId;
    $_SESSION['student_name'] = $fullName;
    $_SESSION['student_code'] = $studentCode;

    $_SESSION['enroll_success'] = "🎉 Welcome, $fullName! Your enrollment application (Code: $studentCode) has been submitted successfully. Please complete your payment to confirm your seat.";

    // Send to payment page
    redirect('index.php?section=payment');

} catch (PDOException $e) {
    error_log("Enrollment Error: " . $e->getMessage());
    $_SESSION['enroll_error'] = 'Registration failed due to a technical error. Please try again or contact us at ' . SITE_EMAIL;
    redirect('index.php?section=enrollment');
}
