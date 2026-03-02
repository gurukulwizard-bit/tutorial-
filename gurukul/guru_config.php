<?php
/**
 * Gurukul Wizard ML Hack - Configuration File
 * Program Code: FEB2601
 */

// ============================================================
// DATABASE CONFIGURATION
// Update these with your shared hosting credentials
// ============================================================
define('DB_HOST',     'localhost');
define('DB_NAME',     'guruDB');
define('DB_USER',     'your_db_username');   // Change this
define('DB_PASS',     'your_db_password');   // Change this
define('DB_CHARSET',  'utf8mb4');

// ============================================================
// SITE CONFIGURATION
// ============================================================
define('SITE_NAME',     'Gurukul Wizard');
define('SITE_TAGLINE',  'ML Hack - Program Code FEB2601');
define('SITE_URL',      'https://yourdomain.com');  // Change this
define('SITE_EMAIL',    'info@gurukul.com');         // Change this
define('ADMIN_EMAIL',   'admin@gurukul.com');        // Change this
define('SITE_PHONE',    '+91 98765 43210');          // Change this

// ============================================================
// PROGRAM CONFIGURATION
// ============================================================
define('PROGRAM_CODE',  'FEB2601');
define('PROGRAM_ID',    1);
define('PROGRAM_FEE',   4999);
define('CURRENCY',      'INR');
define('CURRENCY_SYMBOL', '₹');

// ============================================================
// PAYMENT CONFIGURATION
// UPI IDs for GPay and PhonePe
// ============================================================
define('GPAY_UPI_ID',    'yourname@okaxis');     // Change this
define('PHONEPE_UPI_ID', 'yourname@ybl');        // Change this
define('PAYMENT_NAME',   'Gurukul Wizard');      // Name shown in UPI
define('QR_GPAY',        'assets/images/qr_gpay.png');
define('QR_PHONEPE',     'assets/images/qr_phonepe.png');

// ============================================================
// ZOOM CONFIGURATION
// ============================================================
define('ZOOM_LINK',     'https://zoom.us/j/your-meeting-id');  // Change this
define('ZOOM_ID',       'Your Meeting ID');
define('ZOOM_PASSCODE', 'Your Passcode');
define('CLASS_SCHEDULE', 'Every Saturday & Sunday, 10:00 AM - 12:00 PM IST');

// ============================================================
// FILE UPLOAD CONFIGURATION
// ============================================================
define('UPLOAD_DIR',        'uploads/');
define('MAX_FILE_SIZE',     5 * 1024 * 1024); // 5MB
define('ALLOWED_IMG_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// ============================================================
// SESSION & SECURITY
// ============================================================
define('SESSION_LIFETIME',  3600 * 24); // 24 hours
define('SALT_KEY',          'GurukuLW1z@rdML2026!');  // Change this!

// ============================================================
// TIMEZONE
// ============================================================
date_default_timezone_set('Asia/Kolkata');

// ============================================================
// ERROR REPORTING (set to 0 in production)
// ============================================================
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
