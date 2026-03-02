<?php
/**
 * Gurukul Wizard - Enrollment Form
 * Student Registration for ML Hack FEB2601
 */
if (!isset($program)) {
    require_once __DIR__ . '/guru_db_connect.php';
    $program = getProgramDetails();
}

$isLoggedIn = isStudentLoggedIn();
$successMsg = '';
$errorMsg = '';

// Check for messages from registration process
if (isset($_SESSION['enroll_success'])) {
    $successMsg = $_SESSION['enroll_success'];
    unset($_SESSION['enroll_success']);
}
if (isset($_SESSION['enroll_error'])) {
    $errorMsg = $_SESSION['enroll_error'];
    unset($_SESSION['enroll_error']);
}
?>

<!-- PAGE HEADER -->
<div style="margin-bottom:24px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
        <div style="width:48px;height:48px;background:linear-gradient(135deg,#2e7d32,#66bb6a);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">📝</div>
        <div>
            <h2 style="font-size:1.5rem;font-weight:800;color:#1a237e;">Enrollment Form</h2>
            <p style="font-size:0.85rem;color:#666;">Register for ML Hack — Program Code FEB2601</p>
        </div>
    </div>
</div>

<?php if ($isLoggedIn): ?>
    <!-- Already logged in -->
    <div class="alert alert-info">
        ✅ You are already enrolled! Check your attendance and payment status from the menu.
    </div>
<?php elseif ($successMsg): ?>
    <div class="alert alert-success">
        🎉 <?= htmlspecialchars($successMsg) ?>
    </div>
<?php else: ?>

    <?php if ($errorMsg): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($errorMsg) ?></div>
    <?php endif; ?>

    <!-- ENROLLMENT NOTICE -->
    <div style="background:linear-gradient(135deg,#1a237e,#3949ab);color:white;border-radius:12px;padding:20px 24px;margin-bottom:24px;display:flex;align-items:center;gap:16px;">
        <div style="font-size:2.5rem;">🎓</div>
        <div>
            <strong style="font-size:1rem;">ML Hack — Program FEB2601</strong>
            <p style="font-size:0.82rem;opacity:0.85;margin-top:4px;">
                Starts March 2026 &bull; ₹4,999 one-time fee &bull; 30 seats only &bull; Live on Zoom
            </p>
        </div>
        <div style="margin-left:auto;text-align:right;flex-shrink:0;">
            <div style="font-size:1.6rem;font-weight:900;">₹4,999</div>
            <div style="font-size:0.72rem;opacity:0.75;">Total Fee</div>
        </div>
    </div>

    <!-- ENROLLMENT FORM -->
    <div class="form-section">
        <div class="form-header">
            <h2>📋 Student Registration</h2>
            <p>Fill in your details to enroll in the ML Hack program</p>
        </div>

        <div class="form-body">
            <form id="enrollmentForm" action="guru_register_process.php" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(bin2hex(random_bytes(16))) ?>">
                <input type="hidden" name="program_id" value="<?= $program ? $program['program_id'] : 1 ?>">

                <!-- PERSONAL INFORMATION -->
                <div class="form-section-title">👤 Personal Information</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="full_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" class="form-control"
                               placeholder="Enter your full name" required maxlength="150"
                               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                        <span class="form-error" id="err_full_name"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control"
                               placeholder="your@email.com" required maxlength="150"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        <span class="form-error" id="err_email"></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="phone">Mobile Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" class="form-control"
                               placeholder="10-digit mobile number" required maxlength="15"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        <span class="form-hint">Indian mobile number (10 digits)</span>
                        <span class="form-error" id="err_phone"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="whatsapp">WhatsApp Number</label>
                        <input type="tel" id="whatsapp" name="whatsapp" class="form-control"
                               placeholder="Same as mobile or different"
                               value="<?= htmlspecialchars($_POST['whatsapp'] ?? '') ?>">
                        <span class="form-hint">For study group & announcements</span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="date_of_birth">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                               value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="gender">Gender</label>
                        <select id="gender" name="gender" class="form-control">
                            <option value="">Select gender</option>
                            <option value="Male" <?= ($_POST['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($_POST['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($_POST['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                            <option value="Prefer not to say" <?= ($_POST['gender'] ?? '') === 'Prefer not to say' ? 'selected' : '' ?>>Prefer not to say</option>
                        </select>
                    </div>
                </div>

                <!-- EDUCATION & BACKGROUND -->
                <div class="form-section-title">🎓 Education & Background</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="education">Highest Education <span class="required">*</span></label>
                        <select id="education" name="education" class="form-control" required>
                            <option value="">Select education level</option>
                            <option value="High School" <?= ($_POST['education'] ?? '') === 'High School' ? 'selected' : '' ?>>High School (10th/12th)</option>
                            <option value="Diploma" <?= ($_POST['education'] ?? '') === 'Diploma' ? 'selected' : '' ?>>Diploma</option>
                            <option value="Bachelor's Degree" <?= ($_POST['education'] ?? '') === "Bachelor's Degree" ? 'selected' : '' ?>>Bachelor's Degree (B.E./B.Tech/B.Sc/BCA)</option>
                            <option value="Master's Degree" <?= ($_POST['education'] ?? '') === "Master's Degree" ? 'selected' : '' ?>>Master's Degree (M.E./M.Tech/M.Sc/MCA)</option>
                            <option value="PhD" <?= ($_POST['education'] ?? '') === 'PhD' ? 'selected' : '' ?>>PhD / Doctorate</option>
                            <option value="Other" <?= ($_POST['education'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                        <span class="form-error" id="err_education"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="occupation">Current Occupation</label>
                        <select id="occupation" name="occupation" class="form-control">
                            <option value="">Select occupation</option>
                            <option value="Student">Student</option>
                            <option value="Software Engineer">Software Engineer / Developer</option>
                            <option value="Data Analyst">Data Analyst</option>
                            <option value="Business Analyst">Business Analyst</option>
                            <option value="IT Professional">IT Professional</option>
                            <option value="Researcher">Researcher</option>
                            <option value="Entrepreneur">Entrepreneur</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="city">City <span class="required">*</span></label>
                        <input type="text" id="city" name="city" class="form-control"
                               placeholder="Your city" required
                               value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                        <span class="form-error" id="err_city"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="state">State</label>
                        <select id="state" name="state" class="form-control">
                            <option value="">Select state</option>
                            <?php
                            $states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Jammu & Kashmir','Ladakh','Puducherry','Chandigarh','Other'];
                            foreach ($states as $st): ?>
                                <option value="<?= $st ?>" <?= ($_POST['state'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- ML BACKGROUND -->
                <div class="form-section-title">🤖 ML & Technical Background</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="experience_level">ML Experience Level <span class="required">*</span></label>
                        <select id="experience_level" name="experience_level" class="form-control" required>
                            <option value="">Select your level</option>
                            <option value="Beginner" <?= ($_POST['experience_level'] ?? '') === 'Beginner' ? 'selected' : '' ?>>🐣 Beginner — No ML knowledge</option>
                            <option value="Some Experience" <?= ($_POST['experience_level'] ?? '') === 'Some Experience' ? 'selected' : '' ?>>📚 Some Experience — Heard of ML concepts</option>
                            <option value="Intermediate" <?= ($_POST['experience_level'] ?? '') === 'Intermediate' ? 'selected' : '' ?>>🔬 Intermediate — Built some ML models</option>
                        </select>
                        <span class="form-error" id="err_experience_level"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="python_knowledge">Python Knowledge</label>
                        <select id="python_knowledge" name="python_knowledge" class="form-control">
                            <option value="None" <?= ($_POST['python_knowledge'] ?? 'None') === 'None' ? 'selected' : '' ?>>None — Never coded in Python</option>
                            <option value="Basic" <?= ($_POST['python_knowledge'] ?? '') === 'Basic' ? 'selected' : '' ?>>Basic — Know variables and loops</option>
                            <option value="Intermediate" <?= ($_POST['python_knowledge'] ?? '') === 'Intermediate' ? 'selected' : '' ?>>Intermediate — Functions, OOP</option>
                            <option value="Advanced" <?= ($_POST['python_knowledge'] ?? '') === 'Advanced' ? 'selected' : '' ?>>Advanced — Libraries, frameworks</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="math_background">Math Background</label>
                        <select id="math_background" name="math_background" class="form-control">
                            <option value="Basic" <?= ($_POST['math_background'] ?? 'Basic') === 'Basic' ? 'selected' : '' ?>>Basic — School level math</option>
                            <option value="Intermediate" <?= ($_POST['math_background'] ?? '') === 'Intermediate' ? 'selected' : '' ?>>Intermediate — Statistics, Algebra</option>
                            <option value="Advanced" <?= ($_POST['math_background'] ?? '') === 'Advanced' ? 'selected' : '' ?>>Advanced — Calculus, Linear Algebra</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="how_heard">How did you hear about us?</label>
                        <select id="how_heard" name="how_heard" class="form-control">
                            <option value="">Select source</option>
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Facebook">Facebook</option>
                            <option value="LinkedIn">LinkedIn</option>
                            <option value="YouTube">YouTube</option>
                            <option value="Friend/Colleague">Friend / Colleague</option>
                            <option value="Google Search">Google Search</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width" style="margin-bottom:20px;">
                    <label class="form-label" for="motivation">Why do you want to learn Machine Learning?</label>
                    <textarea id="motivation" name="motivation" class="form-control" rows="3"
                              placeholder="Tell us your motivation and what you hope to achieve..."
                              maxlength="500"><?= htmlspecialchars($_POST['motivation'] ?? '') ?></textarea>
                    <span class="form-hint">Optional — helps us personalize your learning experience</span>
                </div>

                <!-- ACCOUNT SETUP -->
                <div class="form-section-title">🔐 Account Setup</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Create Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Minimum 8 characters" required minlength="8">
                        <span class="form-hint">Use letters, numbers, and symbols</span>
                        <span class="form-error" id="err_password"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm Password <span class="required">*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                               placeholder="Re-enter your password" required>
                        <span class="form-error" id="err_confirm_password"></span>
                    </div>
                </div>

                <!-- TERMS -->
                <div style="background:#f8f9ff;border-radius:10px;padding:16px;margin-bottom:24px;">
                    <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;">
                        <input type="checkbox" id="agree_terms" name="agree_terms" value="1" required
                               style="margin-top:3px;width:18px;height:18px;flex-shrink:0;">
                        <span style="font-size:0.85rem;color:#444;line-height:1.6;">
                            I agree to the <a href="#" style="color:#1a237e;font-weight:600;">Terms & Conditions</a>
                            and <a href="#" style="color:#1a237e;font-weight:600;">Privacy Policy</a>.
                            I understand that enrollment is confirmed only after payment verification.
                            <span class="required">*</span>
                        </span>
                    </label>
                    <span class="form-error" id="err_terms"></span>
                </div>

                <!-- SUBMIT -->
                <button type="submit" class="btn btn-success btn-block btn-lg" id="submitBtn">
                    🚀 Submit Enrollment Application
                </button>

                <p style="text-align:center;font-size:0.8rem;color:#888;margin-top:12px;">
                    After registration, you'll receive payment instructions to complete your enrollment.
                </p>
            </form>
        </div>
    </div>

    <!-- WHAT HAPPENS NEXT -->
    <div class="card mt-20">
        <div class="card-header">
            <span class="card-icon">📋</span>
            <h3>What Happens After Registration?</h3>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:14px;">
                <?php
                $steps = [
                    ['1', '#1a237e', 'Submit Registration Form', 'Fill and submit this form with your details'],
                    ['2', '#e65100', 'Pay Tuition Fee', 'Pay ₹4,999 via GPay or PhonePe QR code'],
                    ['3', '#2e7d32', 'Submit Payment Proof', 'Upload your payment screenshot for verification'],
                    ['4', '#6a1b9a', 'Confirmation Email', 'Receive enrollment confirmation with Zoom link within 24 hours'],
                    ['5', '#1565c0', 'Join WhatsApp Group', 'Get added to the study group for updates and materials'],
                    ['6', '#00695c', 'Attend First Class', 'Join your first live Zoom session on the start date!'],
                ];
                foreach ($steps as [$num, $color, $title, $desc]): ?>
                    <div style="display:flex;align-items:flex-start;gap:14px;">
                        <div style="width:32px;height:32px;background:<?= $color ?>;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.85rem;flex-shrink:0;"><?= $num ?></div>
                        <div>
                            <strong style="font-size:0.9rem;color:#333;"><?= $title ?></strong>
                            <p style="font-size:0.8rem;color:#666;margin-top:2px;"><?= $desc ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

<?php endif; ?>
