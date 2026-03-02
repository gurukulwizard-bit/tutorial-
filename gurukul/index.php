<?php
/**
 * Gurukul Wizard ML Hack - Main Entry Point
 * Program Code: FEB2601
 */
require_once __DIR__ . '/guru_db_connect.php';

$program = getProgramDetails();
$curriculum = $program ? getCurriculum($program['program_id']) : [];

// Determine active section from URL
$section = isset($_GET['section']) ? sanitize($_GET['section']) : 'home';
$validSections = ['home', 'program', 'enrollment', 'payment', 'attendance'];
if (!in_array($section, $validSections)) $section = 'home';

// Student login check
$isLoggedIn = isStudentLoggedIn();
$student = null;
if ($isLoggedIn) {
    $student = getStudentById($_SESSION['student_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gurukul Wizard ML Hack - Machine Learning Program FEB2601. Learn ML from Beginners to Intermediate through live Zoom sessions.">
    <meta name="keywords" content="Machine Learning, ML course, Python, Data Science, online tutorial, Gurukul Wizard">
    <meta name="theme-color" content="#1a237e">
    <title>Gurukul Wizard | ML Hack - Program Code FEB2601</title>
    <link rel="stylesheet" href="assets/css/guru_styles.css">
    <link rel="icon" href="assets/images/favicon.png" type="image/png">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<!-- ============================================================
     HEADER
     ============================================================ -->
<header class="site-header">
    <div class="header-brand">
        <button class="hamburger" id="hamburgerBtn" aria-label="Toggle Menu">
            <span></span><span></span><span></span>
        </button>
        <div class="header-logo">GW</div>
        <div class="header-title">
            <h1>Gurukul Wizard</h1>
            <span class="program-badge">&#127891; ML Hack &bull; Program Code FEB2601</span>
        </div>
    </div>
    <div class="header-actions">
        <?php if ($isLoggedIn && $student): ?>
            <span style="color:rgba(255,255,255,0.7);font-size:0.82rem;">
                👋 <?= htmlspecialchars(explode(' ', $student['full_name'])[0]) ?>
            </span>
            <a href="guru_logout.php" class="btn-header btn-enroll" style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);">Logout</a>
        <?php else: ?>
            <a href="?section=enrollment" class="btn-header btn-enroll" onclick="showSection('enrollment');return false;">
                🚀 Enroll Now
            </a>
        <?php endif; ?>
    </div>
</header>

<!-- Mobile overlay -->
<div class="overlay" id="sidebarOverlay"></div>

<!-- ============================================================
     PAGE WRAPPER - 2 COLUMN LAYOUT
     ============================================================ -->
<div class="page-wrapper">

    <!-- ============================================================
         LEFT SIDEBAR - Visual Icon Menu
         ============================================================ -->
    <aside class="sidebar" id="sidebar">
        <nav class="sidebar-nav">
            <p class="nav-section-title">Navigation</p>

            <!-- Home / Introduction -->
            <a href="?section=home" class="nav-item <?= $section === 'home' ? 'active' : '' ?>" onclick="showSection('home');return false;">
                <div class="nav-icon icon-home">🏠</div>
                <div class="nav-text">
                    <span class="nav-label">Home</span>
                    <span class="nav-sublabel">Introduction</span>
                </div>
            </a>

            <div class="nav-divider"></div>
            <p class="nav-section-title">Program</p>

            <!-- a) PROGRAM MODULE: ML Hack -->
            <a href="?section=program" class="nav-item <?= $section === 'program' ? 'active' : '' ?>" onclick="showSection('program');return false;">
                <div class="nav-icon icon-program">🤖</div>
                <div class="nav-text">
                    <span class="nav-label">Program Module</span>
                    <span class="nav-sublabel">ML Hack Curriculum</span>
                </div>
                <span class="nav-badge">12</span>
            </a>

            <!-- b) ENROLLMENT FORM -->
            <a href="?section=enrollment" class="nav-item <?= $section === 'enrollment' ? 'active' : '' ?>" onclick="showSection('enrollment');return false;">
                <div class="nav-icon icon-enroll">📝</div>
                <div class="nav-text">
                    <span class="nav-label">Enrollment Form</span>
                    <span class="nav-sublabel">Register Now</span>
                </div>
            </a>

            <!-- c) PAY TUITION FEES -->
            <a href="?section=payment" class="nav-item <?= $section === 'payment' ? 'active' : '' ?>" onclick="showSection('payment');return false;">
                <div class="nav-icon icon-payment">💳</div>
                <div class="nav-text">
                    <span class="nav-label">Pay Tuition Fees</span>
                    <span class="nav-sublabel">GPay / PhonePe</span>
                </div>
            </a>

            <!-- d) YOUR ATTENDANCE -->
            <a href="?section=attendance" class="nav-item <?= $section === 'attendance' ? 'active' : '' ?>" onclick="showSection('attendance');return false;">
                <div class="nav-icon icon-attend">📊</div>
                <div class="nav-text">
                    <span class="nav-label">Your Attendance</span>
                    <span class="nav-sublabel">Track Progress</span>
                </div>
            </a>

        </nav>

        <!-- Sidebar Footer - Zoom Info -->
        <div class="sidebar-footer">
            <div class="zoom-info">
                <div class="zoom-icon">📹</div>
                <strong>Live on Zoom</strong>
                <p><?= CLASS_SCHEDULE ?></p>
                <?php if ($isLoggedIn): ?>
                    <a href="<?= ZOOM_LINK ?>" target="_blank" class="btn btn-primary mt-10" style="font-size:0.75rem;padding:8px 16px;">
                        Join Class
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </aside>

    <!-- ============================================================
         MAIN CONTENT - Changeable Middle Column
         ============================================================ -->
    <main class="main-content">

        <!-- ======================================================
             SECTION: HOME / INTRODUCTION
             ====================================================== -->
        <section id="section-home" class="content-section <?= $section === 'home' ? 'active' : '' ?>">
            <?php include 'guru_home.php'; ?>
        </section>

        <!-- ======================================================
             SECTION: PROGRAM MODULE
             ====================================================== -->
        <section id="section-program" class="content-section <?= $section === 'program' ? 'active' : '' ?>">
            <?php include 'guru_program.php'; ?>
        </section>

        <!-- ======================================================
             SECTION: ENROLLMENT FORM
             ====================================================== -->
        <section id="section-enrollment" class="content-section <?= $section === 'enrollment' ? 'active' : '' ?>">
            <?php include 'guru_enrollment.php'; ?>
        </section>

        <!-- ======================================================
             SECTION: PAYMENT
             ====================================================== -->
        <section id="section-payment" class="content-section <?= $section === 'payment' ? 'active' : '' ?>">
            <?php include 'guru_payment.php'; ?>
        </section>

        <!-- ======================================================
             SECTION: ATTENDANCE
             ====================================================== -->
        <section id="section-attendance" class="content-section <?= $section === 'attendance' ? 'active' : '' ?>">
            <?php include 'guru_attendance.php'; ?>
        </section>

    </main>
</div>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="site-footer">
    <p>
        &copy; <?= date('Y') ?> <strong>Gurukul Wizard</strong> &bull;
        ML Hack Program &bull; Code: FEB2601 &bull;
        <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a> &bull;
        <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a>
    </p>
    <p style="margin-top:6px;font-size:0.72rem;opacity:0.6;">
        Powered by Gurukul Wizard &bull; All rights reserved
    </p>
</footer>

<!-- ============================================================
     JAVASCRIPT
     ============================================================ -->
<script src="assets/js/guru_main.js"></script>
<script>
    // Initialize active section from PHP
    document.addEventListener('DOMContentLoaded', function() {
        showSection('<?= $section ?>');
    });
</script>

</body>
</html>
