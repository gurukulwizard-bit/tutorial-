<?php
/**
 * Gurukul Wizard - Student Attendance Page
 * Shows attendance records and progress
 */
if (!isset($program)) {
    require_once __DIR__ . '/guru_db_connect.php';
    $program = getProgramDetails();
}

$isLoggedIn = isStudentLoggedIn();
$student = null;
$attendanceRecords = [];
$summary = ['total_sessions' => 0, 'present_count' => 0, 'absent_count' => 0, 'late_count' => 0];

if ($isLoggedIn) {
    $student = getStudentById($_SESSION['student_id']);
    if ($student && $student['program_id']) {
        $summary = getAttendanceSummary($student['student_id'], $student['program_id']);

        // Get detailed attendance
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT c.module_number, c.module_title, c.week_number, c.zoom_session_date,
                   a.status, a.join_time, a.leave_time, a.duration_mins, a.notes
            FROM guru_curriculum c
            LEFT JOIN guru_attendance a ON c.curriculum_id = a.curriculum_id AND a.student_id = ?
            WHERE c.program_id = ?
            ORDER BY c.sort_order ASC
        ");
        $stmt->execute([$student['student_id'], $student['program_id']]);
        $attendanceRecords = $stmt->fetchAll();
    }
}
?>

<!-- PAGE HEADER -->
<div style="margin-bottom:24px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
        <div style="width:48px;height:48px;background:linear-gradient(135deg,#6a1b9a,#ab47bc);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">📊</div>
        <div>
            <h2 style="font-size:1.5rem;font-weight:800;color:#1a237e;">Your Attendance</h2>
            <p style="font-size:0.85rem;color:#666;">Track your session attendance and progress</p>
        </div>
    </div>
</div>

<?php if (!$isLoggedIn): ?>
    <!-- Not logged in -->
    <div style="background:white;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.1);padding:50px 30px;text-align:center;">
        <div style="font-size:4rem;margin-bottom:16px;">🔐</div>
        <h3 style="font-size:1.3rem;font-weight:700;color:#1a237e;margin-bottom:8px;">Login Required</h3>
        <p style="color:#666;margin-bottom:24px;font-size:0.9rem;">
            Please log in to view your attendance records.
        </p>

        <!-- Login Form -->
        <div style="max-width:380px;margin:0 auto;">
            <?php if (isset($_SESSION['login_error'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($_SESSION['login_error']) ?></div>
                <?php unset($_SESSION['login_error']); ?>
            <?php endif; ?>

            <form action="guru_login_process.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(bin2hex(random_bytes(16))) ?>">
                <div class="form-group" style="margin-bottom:16px;text-align:left;">
                    <label class="form-label" for="login_email">Email Address</label>
                    <input type="email" id="login_email" name="email" class="form-control"
                           placeholder="your@email.com" required>
                </div>
                <div class="form-group" style="margin-bottom:20px;text-align:left;">
                    <label class="form-label" for="login_password">Password</label>
                    <input type="password" id="login_password" name="password" class="form-control"
                           placeholder="Your password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    🔓 Login to My Account
                </button>
            </form>
            <p style="margin-top:16px;font-size:0.82rem;color:#888;">
                Not enrolled yet?
                <a href="#" onclick="showSection('enrollment');return false;" style="color:#1a237e;font-weight:600;">Register here</a>
            </p>
        </div>
    </div>

<?php elseif (!$student || $student['enrollment_status'] === 'Pending'): ?>
    <!-- Enrolled but pending payment -->
    <div class="alert alert-warning">
        ⏳ Your enrollment is pending payment verification. Attendance will be available once your enrollment is confirmed.
        <a href="#" onclick="showSection('payment');return false;" style="font-weight:700;color:#e65100;">Pay Now →</a>
    </div>

<?php else: ?>
    <!-- Logged in student with confirmed enrollment -->

    <!-- STUDENT INFO BANNER -->
    <div style="background:linear-gradient(135deg,#1a237e,#3949ab);color:white;border-radius:12px;padding:20px 24px;margin-bottom:24px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        <div style="width:52px;height:52px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">
            👤
        </div>
        <div style="flex:1;">
            <strong style="font-size:1rem;"><?= htmlspecialchars($student['full_name']) ?></strong>
            <p style="font-size:0.8rem;opacity:0.8;margin-top:2px;">
                Student Code: <?= htmlspecialchars($student['student_code']) ?> &bull;
                Program: <?= htmlspecialchars($student['program_code'] ?? 'FEB2601') ?>
            </p>
        </div>
        <div style="text-align:right;">
            <div style="font-size:0.75rem;opacity:0.75;">Enrollment Status</div>
            <span class="status-badge status-confirmed"><?= htmlspecialchars($student['enrollment_status']) ?></span>
        </div>
    </div>

    <!-- ATTENDANCE SUMMARY -->
    <?php
    $totalSessions = max($summary['total_sessions'], 1);
    $attendancePercent = $summary['total_sessions'] > 0
        ? round(($summary['present_count'] / $summary['total_sessions']) * 100)
        : 0;
    ?>

    <div class="attendance-summary">
        <div class="attend-stat total">
            <div class="stat-icon">📅</div>
            <div class="stat-val"><?= $summary['total_sessions'] ?></div>
            <div class="stat-lbl">Total Sessions</div>
        </div>
        <div class="attend-stat present">
            <div class="stat-icon">✅</div>
            <div class="stat-val"><?= $summary['present_count'] ?></div>
            <div class="stat-lbl">Present</div>
        </div>
        <div class="attend-stat absent">
            <div class="stat-icon">❌</div>
            <div class="stat-val"><?= $summary['absent_count'] ?></div>
            <div class="stat-lbl">Absent</div>
        </div>
        <div class="attend-stat late">
            <div class="stat-icon">⏰</div>
            <div class="stat-val"><?= $summary['late_count'] ?></div>
            <div class="stat-lbl">Late</div>
        </div>
    </div>

    <!-- ATTENDANCE PERCENTAGE -->
    <div class="card mb-20">
        <div class="card-body">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                <strong style="font-size:0.9rem;color:#333;">Overall Attendance</strong>
                <span style="font-size:1.4rem;font-weight:900;color:<?= $attendancePercent >= 75 ? '#2e7d32' : ($attendancePercent >= 50 ? '#f57f17' : '#c62828') ?>;">
                    <?= $attendancePercent ?>%
                </span>
            </div>
            <div class="progress-wrap">
                <div class="progress-bar" style="width:<?= $attendancePercent ?>%"></div>
            </div>
            <p style="font-size:0.78rem;color:#888;margin-top:8px;">
                <?php if ($attendancePercent >= 75): ?>
                    🌟 Excellent attendance! Keep it up!
                <?php elseif ($attendancePercent >= 50): ?>
                    ⚠️ Attendance is below recommended 75%. Try to attend more sessions.
                <?php else: ?>
                    🚨 Low attendance. Please contact your instructor.
                <?php endif; ?>
                Minimum 75% attendance required for certificate.
            </p>
        </div>
    </div>

    <!-- ATTENDANCE TABLE -->
    <div class="attendance-table-wrap">
        <h3>📋 Session-wise Attendance</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module</th>
                        <th>Week</th>
                        <th>Session Date</th>
                        <th>Status</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($attendanceRecords)): ?>
                        <?php foreach ($attendanceRecords as $rec): ?>
                            <tr>
                                <td style="font-weight:700;color:#1a237e;"><?= $rec['module_number'] ?></td>
                                <td>
                                    <strong style="font-size:0.85rem;"><?= htmlspecialchars($rec['module_title']) ?></strong>
                                </td>
                                <td>
                                    <span style="background:#e8eaf6;color:#1a237e;padding:2px 8px;border-radius:10px;font-size:0.75rem;font-weight:600;">
                                        Week <?= $rec['week_number'] ?>
                                    </span>
                                </td>
                                <td style="font-size:0.85rem;color:#555;">
                                    <?= $rec['zoom_session_date'] ? date('d M Y', strtotime($rec['zoom_session_date'])) : '—' ?>
                                </td>
                                <td>
                                    <?php
                                    $status = $rec['status'] ?? null;
                                    $sessionDate = $rec['zoom_session_date'];
                                    if (!$status && $sessionDate && strtotime($sessionDate) > time()):
                                    ?>
                                        <span class="status-badge" style="background:#e3f2fd;color:#1565c0;">Upcoming</span>
                                    <?php elseif (!$status): ?>
                                        <span class="status-badge status-absent">Not Marked</span>
                                    <?php else: ?>
                                        <span class="status-badge status-<?= strtolower($status) ?>"><?= $status ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:0.85rem;color:#555;">
                                    <?= $rec['duration_mins'] ? $rec['duration_mins'] . ' min' : '—' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Show curriculum as upcoming sessions -->
                        <?php
                        $pdo = getDBConnection();
                        $stmt = $pdo->prepare("SELECT * FROM guru_curriculum WHERE program_id = ? ORDER BY sort_order ASC");
                        $stmt->execute([$student['program_id']]);
                        $modules = $stmt->fetchAll();
                        foreach ($modules as $i => $mod): ?>
                            <tr>
                                <td style="font-weight:700;color:#1a237e;"><?= $mod['module_number'] ?></td>
                                <td>
                                    <strong style="font-size:0.85rem;"><?= htmlspecialchars($mod['module_title']) ?></strong>
                                </td>
                                <td>
                                    <span style="background:#e8eaf6;color:#1a237e;padding:2px 8px;border-radius:10px;font-size:0.75rem;font-weight:600;">
                                        Week <?= $mod['week_number'] ?>
                                    </span>
                                </td>
                                <td style="font-size:0.85rem;color:#555;">
                                    <?= $mod['zoom_session_date'] ? date('d M Y', strtotime($mod['zoom_session_date'])) : 'TBA' ?>
                                </td>
                                <td>
                                    <span class="status-badge" style="background:#e3f2fd;color:#1565c0;">Upcoming</span>
                                </td>
                                <td style="font-size:0.85rem;color:#555;">—</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ZOOM JOIN BUTTON -->
    <div style="background:linear-gradient(135deg,#1565c0,#42a5f5);color:white;border-radius:12px;padding:24px;text-align:center;margin-top:24px;">
        <div style="font-size:2rem;margin-bottom:8px;">📹</div>
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Join Live Class on Zoom</h3>
        <p style="font-size:0.85rem;opacity:0.85;margin-bottom:16px;">
            <?= CLASS_SCHEDULE ?><br>
            Meeting ID: <?= ZOOM_ID ?> &bull; Passcode: <?= ZOOM_PASSCODE ?>
        </p>
        <a href="<?= ZOOM_LINK ?>" target="_blank" class="btn btn-primary btn-lg"
           style="background:white;color:#1565c0;">
            🎥 Join Zoom Class
        </a>
    </div>

<?php endif; ?>
