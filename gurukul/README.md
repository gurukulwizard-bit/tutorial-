# Gurukul Wizard — ML Hack Program FEB2601
## Complete Website Setup Guide

---

## 📁 File Structure

```
gurukul/
├── index.php                  ← Main entry point (2-column layout)
├── guru_config.php            ← ⚙️ Configuration (edit this first!)
├── guru_db_connect.php        ← Database connection & helpers
├── guru_database.sql          ← MySQL schema + seed data
├── guru_home.php              ← Home/Introduction content
├── guru_program.php           ← ML Hack curriculum page
├── guru_enrollment.php        ← Student registration form
├── guru_payment.php           ← GPay/PhonePe payment page
├── guru_attendance.php        ← Student attendance tracker
├── guru_register_process.php  ← Form submission handler
├── guru_payment_process.php   ← Payment submission handler
├── guru_login_process.php     ← Student login handler
├── guru_logout.php            ← Student logout
├── guru_admin.php             ← Admin panel
├── .htaccess                  ← Apache security rules
├── assets/
│   ├── css/
│   │   └── guru_styles.css    ← Main stylesheet
│   ├── js/
│   │   └── guru_main.js       ← JavaScript
│   └── images/
│       ├── qr_gpay.png        ← ⚠️ Add your GPay QR code here
│       └── qr_phonepe.png     ← ⚠️ Add your PhonePe QR code here
├── uploads/
│   └── payments/              ← Payment screenshots (auto-created)
└── qr_codes/                  ← Backup QR storage
```

---

## 🚀 Deployment Steps

### Step 1: Upload Files
Upload the entire `gurukul/` folder to your shared hosting via FTP/cPanel File Manager.
Place it in `public_html/` or a subdirectory like `public_html/gurukul/`.

### Step 2: Create Database
1. Login to **cPanel → MySQL Databases**
2. Create database: `guruDB`
3. Create a database user with a strong password
4. Assign the user to the database with **All Privileges**
5. Open **phpMyAdmin**, select `guruDB`, click **Import**
6. Upload `guru_database.sql` and execute

### Step 3: Configure the Site
Edit `guru_config.php` and update:

```php
define('DB_HOST',     'localhost');
define('DB_NAME',     'guruDB');
define('DB_USER',     'your_cpanel_db_username');
define('DB_PASS',     'your_db_password');

define('SITE_URL',    'https://yourdomain.com/gurukul');
define('SITE_EMAIL',  'info@yourdomain.com');
define('ADMIN_EMAIL', 'admin@yourdomain.com');
define('SITE_PHONE',  '+91 XXXXX XXXXX');

define('GPAY_UPI_ID',    'yourname@okaxis');
define('PHONEPE_UPI_ID', 'yourname@ybl');
define('ZOOM_LINK',      'https://zoom.us/j/your-meeting-id');
define('ZOOM_ID',        'Your Meeting ID');
define('ZOOM_PASSCODE',  'Your Passcode');
```

### Step 4: Add QR Code Images
1. Generate QR codes for your UPI IDs using:
   - Google Pay: https://gpay.app.goo.gl/
   - PhonePe: From PhonePe app → Profile → QR Code
2. Save as `assets/images/qr_gpay.png` and `assets/images/qr_phonepe.png`
3. Recommended size: 300×300 pixels

### Step 5: Set File Permissions
```
uploads/          → 755
uploads/payments/ → 755
assets/           → 755
```

### Step 6: Change Admin Password
1. Go to `yourdomain.com/gurukul/guru_admin.php`
2. Login with: username `admin`, password `password` (default)
3. **Immediately change the password** in the database via phpMyAdmin:
   ```sql
   UPDATE guru_admins 
   SET password_hash = '$2y$10$YOUR_NEW_HASH' 
   WHERE username = 'admin';
   ```
   Generate hash with: `echo password_hash('YourNewPassword', PASSWORD_BCRYPT);`

---

## 🗄️ Database Tables

| Table | Purpose |
|-------|---------|
| `guru_programs` | Program/course information |
| `guru_students` | Enrolled student records |
| `guru_payments` | Payment transactions |
| `guru_curriculum` | Course modules & lessons |
| `guru_attendance` | Session attendance records |
| `guru_admins` | Admin users |
| `guru_sessions` | Student login sessions |
| `guru_notifications` | System notifications |

---

## 🌐 Website Pages

| URL | Page |
|-----|------|
| `index.php` | Home (Introduction) |
| `index.php?section=program` | ML Hack Curriculum |
| `index.php?section=enrollment` | Student Registration |
| `index.php?section=payment` | Pay Tuition Fees |
| `index.php?section=attendance` | Attendance Tracker |
| `guru_admin.php` | Admin Panel |

---

## 👨‍💼 Admin Panel Features

- **Dashboard**: Student stats, revenue, recent registrations
- **Students**: View all enrolled students
- **Payments**: Verify payment submissions, view screenshots
- **Attendance**: Mark session-wise attendance for all students
- **Curriculum**: View all 12 modules

---

## 💳 Payment Flow

1. Student registers → gets student code
2. Student goes to Payment page
3. Selects GPay or PhonePe
4. Scans QR code and pays ₹4,999
5. Uploads payment screenshot + UPI transaction ID
6. Admin verifies in admin panel
7. Student enrollment status changes to "Confirmed"
8. Student gets Zoom link access

---

## 📱 Mobile Responsive

The website is fully responsive:
- Desktop: 2-column layout (sidebar + content)
- Mobile: Hamburger menu, collapsible sidebar
- All forms optimized for mobile input

---

## 🔒 Security Features

- PDO prepared statements (SQL injection prevention)
- `password_hash()` for passwords (bcrypt)
- Input sanitization on all forms
- `.htaccess` security headers
- Session security (httponly cookies)
- File upload validation (type + size)
- CSRF token on forms

---

## 📞 Support

For technical issues, contact: admin@gurukul.com
