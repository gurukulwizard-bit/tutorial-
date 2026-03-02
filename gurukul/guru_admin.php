<?php
/**
 * Gurukul Wizard - Admin Panel
 * Manage students, payments, and attendance
 */
require_once __DIR__ . '/guru_db_connect.php';
startSecureSession();

// Admin authentication
if (!isset($_SESSION['admin_id'])) {
    // Show login form
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM guru_admins WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id']   = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];

            // Update last login
            $pdo->prepare("UPDATE guru_admins SET last_login = NOW() WHERE admin_id = ?")->execute([$admin['admin_id']]);
            header('Location: guru_admin.php');
            exit;
        } else {
            $loginError = 'Invalid username or password.';
        }
    }

    // Show login page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login — Gurukul Wizard</title>
        <link rel="stylesheet" href="assets/css/guru_styles.css">
        <style>
            body { background: linear-gradient(135deg, #0a0e2e, #1a237e); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            .login-box { background: white; border-radius: 16px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
        </style>
    </head>
    <body>
        <div class="login-box">
            <div style="text-align:center;margin-bottom:28px;">
                <div style="width:60px;height:60px;background:linear-gradient(135deg,#ff6f00,#ffa040);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:900;color:white;margin:0 auto 12px;">GW</div>
                <h2 style="font-size:1.3rem;font-weight:800;color:#1a237e;">Admin Login</h2>
                <p style="font-size:0.82rem;color:#888;">Gurukul Wizard ML Hack</p>
            </div>
            <?php if (isset($loginError)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($loginError) ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="admin_login" value="1">
                <div class="form-group" style="margin-bottom:16px;">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="admin" required autofocus>
                </div>
                <div class="form-group" style="margin-bottom:24px;">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">🔓 Login</button>
            </form>
            <p style="text-align:center;margin-top:16px;font-size:0.78rem;color:#888;">
                <a href="index.php" style="color:#1a237e;">← Back to Website</a>
            </p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Admin logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: guru_admin.php');
    exit;
}

// Handle admin actions
$action = sanitize($_GET['action'] ?? 'dashboard');
$msg = '';

// Verify payment
if ($action === 'verify_payment' && isset($_GET['id'])) {
    $payId = (int)$_GET['id'];
    $pdo = getDBConnection();
    $pdo->prepare("UPDATE guru_payments SET payment_status = 'Verified', verified_by = ?, verified_at = NOW() WHERE payment_id = ?")
        ->execute([$_SESSION['admin_id'], $payId]);

    // Get student and update enrollment status
    $stmt = $pdo->prepare("SELECT student_id FROM guru_payments WHERE payment_id = ?");
    $stmt->execute([$payId]);
    $pay = $stmt->fetch();
    if ($pay) {
        $pdo->prepare("UPDATE guru_students SET enrollment_status = 'Confirmed' WHERE student_id = ?")
            ->execute([$pay['student_id']]);
    }
    $msg = 'Payment verified and enrollment confirmed!';
    $action = 'payments';
}

// Mark attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_attendance'])) {
    $pdo = getDBConnection();
    $curriculumId = (int)$_POST['curriculum_id'];
    $programId    = (int)$_POST['program_id'];
    $sessionDate  = sanitize($_POST['session_date']);

    // Get all confirmed students
    $students = $pdo->prepare("SELECT student_id FROM guru_students WHERE program_id = ? AND enrollment_status = 'Confirmed'");
    $students->execute([$programId]);
    $studentList = $students->fetchAll();

    foreach ($studentList as $s) {
        $sid = $s['student_id'];
        $status = sanitize($_POST['attendance'][$sid] ?? 'Absent');

        $pdo->prepare("
            INSERT INTO guru_attendance (student_id, curriculum_id, program_id, session_date, status)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)
        ")->execute([$sid, $curriculumId, $programId, $sessionDate, $status]);
    }
    $msg = 'Attendance marked successfully!';
    $action = 'attendance_mgmt';
}

// Get stats
$pdo = getDBConnection();
$stats = [];
$stats['total_students'] = $pdo->query("SELECT COUNT(*) FROM guru_students")->fetchColumn();
$stats['confirmed']      = $pdo->query("SELECT COUNT(*) FROM guru_students WHERE enrollment_status = 'Confirmed'")->fetchColumn();
$stats['pending']        = $pdo->query("SELECT COUNT(*) FROM guru_students WHERE enrollment_status = 'Pending'")->fetchColumn();
$stats['payments_pending'] = $pdo->query("SELECT COUNT(*) FROM guru_payments WHERE payment_status = 'Submitted'")->fetchColumn();
$stats['revenue']        = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM guru_payments WHERE payment_status = 'Verified'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Gurukul Wizard ML Hack</title>
    <link rel="stylesheet" href="assets/css/guru_styles.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 220px; background: var(--bg-dark); padding: 20px 0; position: fixed; top: 0; bottom: 0; left: 0; overflow-y: auto; }
        .admin-sidebar .brand { padding: 16px 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .admin-sidebar .brand h2 { font-size: 1rem; font-weight: 800; color: white; }
        .admin-sidebar .brand p { font-size: 0.72rem; color: var(--text-muted); margin-top: 2px; }
        .admin-nav a { display: flex; align-items: center; gap: 10px; padding: 12px 20px; color: rgba(255,255,255,0.7); font-size: 0.85rem; transition: var(--transition); }
        .admin-nav a:hover, .admin-nav a.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid var(--accent); }
        .admin-main { margin-left: 220px; flex: 1; padding: 30px; background: var(--bg-main); }
        .admin-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
        .admin-header h1 { font-size: 1.4rem; font-weight: 800; color: var(--primary); }
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; box-shadow: var(--card-shadow); border-left: 4px solid; }
        .stat-card .s-val { font-size: 2rem; font-weight: 900; line-height: 1; }
        .stat-card .s-lbl { font-size: 0.78rem; color: #888; margin-top: 4px; text-transform: uppercase; }
        @media (max-width: 768px) {
            .admin-sidebar { display: none; }
            .admin-main { margin-left: 0; padding: 16px; }
        }
    </style>
</head>
<body>
<div class="admin-layout">

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <div class="brand">
            <h2>🎓 Gurukul Admin</h2>
            <p>ML Hack FEB2601</p>
            <p style="margin-top:8px;font-size:0.72rem;color:var(--accent-light);">
                👤 <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </p>
        </div>
        <nav class="admin-nav" style="margin-top:16px;">
            <a href="?action=dashboard" class="<?= $action === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="?action=students" class="<?= $action === 'students' ? 'active' : '' ?>">👥 Students</a>
            <a href="?action=payments" class="<?= $action === 'payments' ? 'active' : '' ?>">
                💳 Payments
                <?php if ($stats['payments_pending'] > 0): ?>
                    <span style="background:var(--accent);color:white;font-size:0.65rem;padding:2px 6px;border-radius:10px;margin-left:auto;"><?= $stats['payments_pending'] ?></span>
                <?php endif; ?>
            </a>
            <a href="?action=attendance_mgmt" class="<?= $action === 'attendance_mgmt' ? 'active' : '' ?>">📋 Attendance</a>
            <a href="?action=curriculum" class="<?= $action === 'curriculum' ? 'active' : '' ?>">📚 Curriculum</a>
            <a href="index.php" target="_blank">🌐 View Website</a>
            <a href="?logout=1" style="color:#ff6b6b;">🚪 Logout</a>
        </nav>
    </aside>

    <!-- Admin Main Content -->
    <main class="admin-main">

        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <!-- ============================================================
             DASHBOARD
             ============================================================ -->
        <?php if ($action === 'dashboard'): ?>
            <div class="admin-header">
                <h1>📊 Dashboard</h1>
                <span style="font-size:0.82rem;color:#888;"><?= date('d M Y, H:i') ?> IST</span>
            </div>

            <div class="stat-grid">
                <div class="stat-card" style="border-color:#1565c0;">
                    <div class="s-val" style="color:#1565c0;"><?= $stats['total_students'] ?></div>
                    <div class="s-lbl">Total Registrations</div>
                </div>
                <div class="stat-card" style="border-color:#2e7d32;">
                    <div class="s-val" style="color:#2e7d32;"><?= $stats['confirmed'] ?></div>
                    <div class="s-lbl">Confirmed Students</div>
                </div>
                <div class="stat-card" style="border-color:#f57f17;">
                    <div class="s-val" style="color:#f57f17;"><?= $stats['pending'] ?></div>
                    <div class="s-lbl">Pending Enrollment</div>
                </div>
                <div class="stat-card" style="border-color:#e65100;">
                    <div class="s-val" style="color:#e65100;"><?= $stats['payments_pending'] ?></div>
                    <div class="s-lbl">Payments to Verify</div>
                </div>
                <div class="stat-card" style="border-color:#6a1b9a;">
                    <div class="s-val" style="color:#6a1b9a;">₹<?= number_format($stats['revenue']) ?></div>
                    <div class="s-lbl">Verified Revenue</div>
                </div>
            </div>

            <!-- Recent Registrations -->
            <div class="card">
                <div class="card-header"><span class="card-icon">👥</span><h3>Recent Registrations</h3></div>
                <div class="card-body" style="padding:0;">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Student Code</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Date</th></tr></thead>
                            <tbody>
                                <?php
                                $recent = $pdo->query("SELECT * FROM guru_students ORDER BY created_at DESC LIMIT 10")->fetchAll();
                                foreach ($recent as $s): ?>
                                    <tr>
                                        <td><code style="font-size:0.78rem;"><?= htmlspecialchars($s['student_code']) ?></code></td>
                                        <td><?= htmlspecialchars($s['full_name']) ?></td>
                                        <td style="font-size:0.82rem;"><?= htmlspecialchars($s['email']) ?></td>
                                        <td><?= htmlspecialchars($s['phone']) ?></td>
                                        <td><span class="status-badge status-<?= strtolower($s['enrollment_status']) ?>"><?= $s['enrollment_status'] ?></span></td>
                                        <td style="font-size:0.8rem;"><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <!-- ============================================================
             STUDENTS
             ============================================================ -->
        <?php elseif ($action === 'students'): ?>
            <div class="admin-header">
                <h1>👥 All Students</h1>
                <span style="font-size:0.85rem;color:#888;"><?= $stats['total_students'] ?> total</span>
            </div>
            <div class="card">
                <div class="card-body" style="padding:0;">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Code</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Level</th><th>Status</th><th>Enrolled</th></tr></thead>
                            <tbody>
                                <?php
                                $students = $pdo->query("SELECT * FROM guru_students ORDER BY created_at DESC")->fetchAll();
                                foreach ($students as $s): ?>
                                    <tr>
                                        <td><code style="font-size:0.75rem;"><?= htmlspecialchars($s['student_code']) ?></code></td>
                                        <td><strong style="font-size:0.88rem;"><?= htmlspecialchars($s['full_name']) ?></strong></td>
                                        <td style="font-size:0.8rem;"><?= htmlspecialchars($s['email']) ?></td>
                                        <td><?= htmlspecialchars($s['phone']) ?></td>
                                        <td><?= htmlspecialchars($s['city']) ?></td>
                                        <td><span style="font-size:0.75rem;"><?= htmlspecialchars($s['experience_level']) ?></span></td>
                                        <td><span class="status-badge status-<?= strtolower($s['enrollment_status']) ?>"><?= $s['enrollment_status'] ?></span></td>
                                        <td style="font-size:0.78rem;"><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <!-- ============================================================
             PAYMENTS
             ============================================================ -->
        <?php elseif ($action === 'payments'): ?>
            <div class="admin-header">
                <h1>💳 Payment Management</h1>
            </div>
            <div class="card">
                <div class="card-body" style="padding:0;">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Ref</th><th>Student</th><th>Amount</th><th>Method</th><th>UPI Txn ID</th><th>Date</th><th>Status</th><th>Screenshot</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php
                                $payments = $pdo->query("
                                    SELECT p.*, s.full_name, s.email
                                    FROM guru_payments p
                                    JOIN guru_students s ON p.student_id = s.student_id
                                    ORDER BY p.created_at DESC
                                ")->fetchAll();
                                foreach ($payments as $p): ?>
                                    <tr>
                                        <td><code style="font-size:0.72rem;"><?= htmlspecialchars($p['payment_ref']) ?></code></td>
                                        <td>
                                            <strong style="font-size:0.85rem;"><?= htmlspecialchars($p['full_name']) ?></strong><br>
                                            <span style="font-size:0.75rem;color:#888;"><?= htmlspecialchars($p['email']) ?></span>
                                        </td>
                                        <td><strong>₹<?= number_format($p['amount'], 2) ?></strong></td>
                                        <td><?= htmlspecialchars($p['payment_method']) ?></td>
                                        <td style="font-size:0.78rem;"><?= htmlspecialchars($p['upi_transaction_id']) ?></td>
                                        <td style="font-size:0.78rem;"><?= $p['payment_date'] ? date('d M Y H:i', strtotime($p['payment_date'])) : '—' ?></td>
                                        <td><span class="status-badge status-<?= strtolower($p['payment_status']) ?>"><?= $p['payment_status'] ?></span></td>
                                        <td>
                                            <?php if ($p['payment_screenshot']): ?>
                                                <a href="<?= htmlspecialchars($p['payment_screenshot']) ?>" target="_blank"
                                                   style="color:#1a237e;font-size:0.8rem;font-weight:600;">View 📷</a>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($p['payment_status'] === 'Submitted'): ?>
                                                <a href="?action=verify_payment&id=<?= $p['payment_id'] ?>"
                                                   class="btn btn-success" style="padding:6px 12px;font-size:0.75rem;"
                                                   onclick="return confirm('Verify this payment?')">
                                                    ✅ Verify
                                                </a>
                                            <?php else: ?>
                                                <span style="font-size:0.78rem;color:#888;">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <!-- ============================================================
             ATTENDANCE MANAGEMENT
             ============================================================ -->
        <?php elseif ($action === 'attendance_mgmt'): ?>
            <div class="admin-header">
                <h1>📋 Mark Attendance</h1>
            </div>

            <!-- Select Module -->
            <div class="card mb-20">
                <div class="card-header"><span class="card-icon">📅</span><h3>Select Session to Mark Attendance</h3></div>
                <div class="card-body">
                    <form method="GET" style="display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end;">
                        <input type="hidden" name="action" value="attendance_mgmt">
                        <div class="form-group" style="flex:1;min-width:200px;">
                            <label class="form-label">Select Module/Session</label>
                            <select name="curriculum_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Select Module --</option>
                                <?php
                                $modules = $pdo->query("SELECT c.*, p.program_name FROM guru_curriculum c JOIN guru_programs p ON c.program_id = p.program_id ORDER BY c.sort_order")->fetchAll();
                                $selCurr = (int)($_GET['curriculum_id'] ?? 0);
                                foreach ($modules as $m): ?>
                                    <option value="<?= $m['curriculum_id'] ?>" <?= $selCurr === (int)$m['curriculum_id'] ? 'selected' : '' ?>>
                                        Module <?= $m['module_number'] ?>: <?= htmlspecialchars($m['module_title']) ?> (Week <?= $m['week_number'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($selCurr > 0):
                $currInfo = $pdo->prepare("SELECT * FROM guru_curriculum WHERE curriculum_id = ?");
                $currInfo->execute([$selCurr]);
                $currInfo = $currInfo->fetch();

                $confirmedStudents = $pdo->prepare("
                    SELECT s.*, a.status as att_status
                    FROM guru_students s
                    LEFT JOIN guru_attendance a ON s.student_id = a.student_id AND a.curriculum_id = ?
                    WHERE s.program_id = ? AND s.enrollment_status = 'Confirmed'
                    ORDER BY s.full_name
                ");
                $confirmedStudents->execute([$selCurr, $currInfo['program_id']]);
                $confirmedStudents = $confirmedStudents->fetchAll();
            ?>
                <div class="card">
                    <div class="card-header">
                        <span class="card-icon">✏️</span>
                        <h3>Module <?= $currInfo['module_number'] ?>: <?= htmlspecialchars($currInfo['module_title']) ?></h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="mark_attendance" value="1">
                            <input type="hidden" name="curriculum_id" value="<?= $selCurr ?>">
                            <input type="hidden" name="program_id" value="<?= $currInfo['program_id'] ?>">
                            <div class="form-group" style="margin-bottom:20px;max-width:250px;">
                                <label class="form-label">Session Date</label>
                                <input type="date" name="session_date" class="form-control"
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="table-responsive">
                                <table>
                                    <thead><tr><th>#</th><th>Student</th><th>Code</th><th>Attendance</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($confirmedStudents as $i => $s): ?>
                                            <tr>
                                                <td><?= $i + 1 ?></td>
                                                <td>
                                                    <strong><?= htmlspecialchars($s['full_name']) ?></strong><br>
                                                    <span style="font-size:0.75rem;color:#888;"><?= htmlspecialchars($s['email']) ?></span>
                                                </td>
                                                <td><code style="font-size:0.75rem;"><?= htmlspecialchars($s['student_code']) ?></code></td>
                                                <td>
                                                    <select name="attendance[<?= $s['student_id'] ?>]" class="form-control" style="width:140px;">
                                                        <?php foreach (['Present','Absent','Late','Excused'] as $opt): ?>
                                                            <option value="<?= $opt ?>" <?= ($s['att_status'] ?? 'Absent') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div style="margin-top:20px;">
                                <button type="submit" class="btn btn-success">✅ Save Attendance</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

        <!-- ============================================================
             CURRICULUM
             ============================================================ -->
        <?php elseif ($action === 'curriculum'): ?>
            <div class="admin-header">
                <h1>📚 Curriculum Overview</h1>
            </div>
            <div class="card">
                <div class="card-body" style="padding:0;">
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>#</th><th>Module Title</th><th>Week</th><th>Session Date</th><th>Published</th></tr></thead>
                            <tbody>
                                <?php
                                $mods = $pdo->query("SELECT * FROM guru_curriculum ORDER BY sort_order")->fetchAll();
                                foreach ($mods as $m): ?>
                                    <tr>
                                        <td style="font-weight:700;color:#1a237e;"><?= $m['module_number'] ?></td>
                                        <td><strong style="font-size:0.88rem;"><?= htmlspecialchars($m['module_title']) ?></strong></td>
                                        <td><span style="background:#e8eaf6;color:#1a237e;padding:2px 8px;border-radius:10px;font-size:0.75rem;">Week <?= $m['week_number'] ?></span></td>
                                        <td style="font-size:0.82rem;"><?= $m['zoom_session_date'] ? date('d M Y H:i', strtotime($m['zoom_session_date'])) : '<em style="color:#aaa;">Not set</em>' ?></td>
                                        <td><span class="status-badge <?= $m['is_published'] ? 'status-confirmed' : 'status-absent' ?>"><?= $m['is_published'] ? 'Published' : 'Draft' ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </main>
</div>
</body>
</html>
