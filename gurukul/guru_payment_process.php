<?php
/**
 * Gurukul Wizard - Payment Submission Processor
 * Handles payment proof upload and submission
 */
require_once __DIR__ . '/guru_db_connect.php';
startSecureSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?section=payment');
}

// ============================================================
// COLLECT INPUT
// ============================================================
$programId      = (int)($_POST['program_id'] ?? PROGRAM_ID);
$paymentMethod  = sanitize($_POST['payment_method'] ?? '');
$upiTxnId       = sanitize($_POST['upi_transaction_id'] ?? '');
$paymentDate    = sanitize($_POST['payment_date'] ?? '');
$remarks        = sanitize($_POST['pay_remarks'] ?? '');

// For non-logged-in users
$payName  = sanitize($_POST['pay_name'] ?? '');
$payEmail = strtolower(trim($_POST['pay_email'] ?? ''));

// ============================================================
// FIND STUDENT
// ============================================================
$studentId = null;

if (isStudentLoggedIn()) {
    $studentId = $_SESSION['student_id'];
} elseif (!empty($payEmail)) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT student_id FROM guru_students WHERE email = ?");
    $stmt->execute([$payEmail]);
    $row = $stmt->fetch();
    if ($row) {
        $studentId = $row['student_id'];
    }
}

if (!$studentId) {
    $_SESSION['payment_error'] = 'Student record not found. Please register first or login.';
    redirect('index.php?section=payment');
}

// ============================================================
// VALIDATION
// ============================================================
$errors = [];

$validMethods = ['GPay', 'PhonePe', 'UPI', 'Bank Transfer', 'Other'];
if (!in_array($paymentMethod, $validMethods)) {
    $errors[] = 'Please select a valid payment method.';
}

if (empty($upiTxnId)) {
    $errors[] = 'Please enter the UPI Transaction ID.';
}

if (empty($paymentDate)) {
    $errors[] = 'Please enter the payment date and time.';
}

// File upload validation
$screenshotPath = null;
if (!isset($_FILES['payment_screenshot']) || $_FILES['payment_screenshot']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'Please upload your payment screenshot.';
} else {
    $file = $_FILES['payment_screenshot'];

    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = 'Screenshot file size must be under 5MB.';
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, ALLOWED_IMG_TYPES)) {
        $errors[] = 'Only JPG, PNG, GIF, or WebP images are allowed.';
    }

    if (empty($errors)) {
        // Create upload directory
        $uploadDir = __DIR__ . '/uploads/payments/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'pay_' . $studentId . '_' . time() . '.' . strtolower($ext);
        $destPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            $screenshotPath = 'uploads/payments/' . $filename;
        } else {
            $errors[] = 'Failed to upload screenshot. Please try again.';
        }
    }
}

if (!empty($errors)) {
    $_SESSION['payment_error'] = implode(' | ', $errors);
    redirect('index.php?section=payment');
}

// ============================================================
// INSERT PAYMENT RECORD
// ============================================================
try {
    $pdo = getDBConnection();
    $payRef = generatePaymentRef();

    $stmt = $pdo->prepare("
        INSERT INTO guru_payments (
            payment_ref, student_id, program_id, amount, currency,
            payment_method, upi_transaction_id, payment_screenshot,
            payment_date, payment_status, remarks
        ) VALUES (
            ?, ?, ?, ?, 'INR',
            ?, ?, ?,
            ?, 'Submitted', ?
        )
    ");

    $stmt->execute([
        $payRef, $studentId, $programId, PROGRAM_FEE, 
        $paymentMethod, $upiTxnId, $screenshotPath,
        $paymentDate, $remarks
    ]);

    // Add notification
    $notifStmt = $pdo->prepare("
        INSERT INTO guru_notifications (student_id, title, message, type)
        VALUES (?, 'Payment Submitted for Verification', ?, 'Payment')
    ");
    $notifStmt->execute([
        $studentId,
        "Your payment of ₹" . PROGRAM_FEE . " via $paymentMethod has been submitted (Ref: $payRef). Our team will verify within 24 hours."
    ]);

    $_SESSION['payment_success'] = "✅ Payment submitted successfully! Reference: $payRef. Our team will verify your payment within 24 hours and send confirmation to your email.";
    redirect('index.php?section=payment');

} catch (PDOException $e) {
    error_log("Payment Error: " . $e->getMessage());
    $_SESSION['payment_error'] = 'Payment submission failed. Please try again or contact us at ' . SITE_EMAIL;
    redirect('index.php?section=payment');
}
