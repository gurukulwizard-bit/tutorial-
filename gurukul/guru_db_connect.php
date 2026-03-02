<?php
/**
 * Gurukul Wizard ML Hack - Database Connection
 * Uses PDO for secure database operations
 */

require_once __DIR__ . '/guru_config.php';

function getDBConnection(): PDO {
    static $pdo = null;
    
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("DB Connection Error: " . $e->getMessage());
            die(json_encode(['error' => 'Database connection failed. Please try again later.']));
        }
    }
    return $pdo;
}

/**
 * Generate unique student code
 */
function generateStudentCode(): string {
    return 'GW-' . PROGRAM_CODE . '-' . strtoupper(substr(uniqid(), -6));
}

/**
 * Generate unique payment reference
 */
function generatePaymentRef(): string {
    return 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -8));
}

/**
 * Sanitize input
 */
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate Indian phone number
 */
function isValidPhone(string $phone): bool {
    $phone = preg_replace('/\D/', '', $phone);
    return preg_match('/^[6-9]\d{9}$/', $phone) === 1;
}

/**
 * Get program details
 */
function getProgramDetails(): array|false {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM guru_programs WHERE program_code = ? AND is_active = 1");
    $stmt->execute([PROGRAM_CODE]);
    return $stmt->fetch();
}

/**
 * Get curriculum modules
 */
function getCurriculum(int $programId): array {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM guru_curriculum WHERE program_id = ? AND is_published = 1 ORDER BY sort_order ASC");
    $stmt->execute([$programId]);
    return $stmt->fetchAll();
}

/**
 * Check if email already registered
 */
function isEmailRegistered(string $email): bool {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT student_id FROM guru_students WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch() !== false;
}

/**
 * Get student by ID
 */
function getStudentById(int $studentId): array|false {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT s.*, p.program_name, p.program_code FROM guru_students s LEFT JOIN guru_programs p ON s.program_id = p.program_id WHERE s.student_id = ?");
    $stmt->execute([$studentId]);
    return $stmt->fetch();
}

/**
 * Get student attendance summary
 */
function getAttendanceSummary(int $studentId, int $programId): array {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_sessions,
            SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
            SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
            SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) as late_count
        FROM guru_curriculum c
        LEFT JOIN guru_attendance a ON c.curriculum_id = a.curriculum_id AND a.student_id = ?
        WHERE c.program_id = ? AND c.zoom_session_date <= NOW()
    ");
    $stmt->execute([$studentId, $programId]);
    return $stmt->fetch() ?: ['total_sessions' => 0, 'present_count' => 0, 'absent_count' => 0, 'late_count' => 0];
}

/**
 * Start session safely
 */
function startSecureSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

/**
 * Check if student is logged in
 */
function isStudentLoggedIn(): bool {
    startSecureSession();
    return isset($_SESSION['student_id']) && !empty($_SESSION['student_id']);
}

/**
 * Redirect helper
 */
function redirect(string $url): void {
    header("Location: $url");
    exit;
}
