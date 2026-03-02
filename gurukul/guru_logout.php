<?php
/**
 * Gurukul Wizard - Student Logout
 */
require_once __DIR__ . '/guru_db_connect.php';
startSecureSession();
session_destroy();
header('Location: index.php');
exit;
