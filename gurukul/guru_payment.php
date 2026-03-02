<?php
/**
 * Gurukul Wizard - Pay Tuition Fees
 * GPay / PhonePe QR Code Payment Page
 */
if (!isset($program)) {
    require_once __DIR__ . '/guru_db_connect.php';
    $program = getProgramDetails();
}

$isLoggedIn = isStudentLoggedIn();
$student = null;
$existingPayment = null;

if ($isLoggedIn) {
    $student = getStudentById($_SESSION['student_id']);
    // Check existing payment
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM guru_payments WHERE student_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$_SESSION['student_id']]);
    $existingPayment = $stmt->fetch();
}

$successMsg = '';
$errorMsg = '';
if (isset($_SESSION['payment_success'])) {
    $successMsg = $_SESSION['payment_success'];
    unset($_SESSION['payment_success']);
}
if (isset($_SESSION['payment_error'])) {
    $errorMsg = $_SESSION['payment_error'];
    unset($_SESSION['payment_error']);
}
?>

<!-- PAGE HEADER -->
<div style="margin-bottom:24px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
        <div style="width:48px;height:48px;background:linear-gradient(135deg,#e65100,#ffa726);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">💳</div>
        <div>
            <h2 style="font-size:1.5rem;font-weight:800;color:#1a237e;">Pay Tuition Fees</h2>
            <p style="font-size:0.85rem;color:#666;">Secure payment via GPay or PhonePe UPI</p>
        </div>
    </div>
</div>

<?php if ($successMsg): ?>
    <div class="alert alert-success">🎉 <?= htmlspecialchars($successMsg) ?></div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<?php if ($existingPayment && in_array($existingPayment['payment_status'], ['Verified', 'Submitted'])): ?>
    <!-- Payment already done -->
    <div style="background:linear-gradient(135deg,#2e7d32,#43a047);color:white;border-radius:12px;padding:30px;text-align:center;margin-bottom:24px;">
        <div style="font-size:3rem;margin-bottom:12px;">✅</div>
        <h3 style="font-size:1.4rem;font-weight:800;margin-bottom:8px;">Payment <?= $existingPayment['payment_status'] ?>!</h3>
        <p style="opacity:0.9;margin-bottom:16px;">
            Reference: <strong><?= htmlspecialchars($existingPayment['payment_ref']) ?></strong><br>
            Amount: <strong>₹<?= number_format($existingPayment['amount'], 2) ?></strong> via <?= htmlspecialchars($existingPayment['payment_method']) ?>
        </p>
        <?php if ($existingPayment['payment_status'] === 'Submitted'): ?>
            <p style="font-size:0.85rem;opacity:0.8;">Your payment is under review. You'll receive confirmation within 24 hours.</p>
        <?php else: ?>
            <p style="font-size:0.85rem;opacity:0.8;">Your enrollment is confirmed! Check your email for Zoom details.</p>
        <?php endif; ?>
    </div>

<?php else: ?>

    <div class="payment-container">

        <!-- FEE DISPLAY -->
        <div class="fee-display">
            <div style="font-size:0.85rem;opacity:0.8;margin-bottom:8px;">ML Hack Program — FEB2601</div>
            <div class="fee-amount">₹4,999</div>
            <div class="fee-label">One-time Tuition Fee</div>
            <div class="fee-includes" style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.2);">
                ✅ 12 Modules &nbsp;|&nbsp; ✅ 24 Live Sessions &nbsp;|&nbsp; ✅ Study Materials &nbsp;|&nbsp; ✅ Certificate
            </div>
        </div>

        <!-- STEP 1: Choose Payment Method -->
        <div style="margin-bottom:24px;">
            <h3 style="font-size:1rem;font-weight:700;color:#1a237e;margin-bottom:16px;">
                Step 1: Choose Payment Method
            </h3>
            <div class="payment-methods">
                <!-- GPay -->
                <div class="payment-method-card" id="card-gpay" onclick="selectPayment('gpay')">
                    <span class="method-logo">📱</span>
                    <h4>Google Pay</h4>
                    <p>Pay via GPay UPI</p>
                    <div style="margin-top:10px;background:#e8f5e9;color:#2e7d32;padding:4px 10px;border-radius:10px;font-size:0.72rem;font-weight:700;display:inline-block;">
                        Instant Transfer
                    </div>
                </div>
                <!-- PhonePe -->
                <div class="payment-method-card" id="card-phonepe" onclick="selectPayment('phonepe')">
                    <span class="method-logo">💜</span>
                    <h4>PhonePe</h4>
                    <p>Pay via PhonePe UPI</p>
                    <div style="margin-top:10px;background:#f3e5f5;color:#6a1b9a;padding:4px 10px;border-radius:10px;font-size:0.72rem;font-weight:700;display:inline-block;">
                        Instant Transfer
                    </div>
                </div>
            </div>
        </div>

        <!-- STEP 2: Scan QR Code -->
        <div id="qr-gpay" class="qr-display">
            <h3>📱 Google Pay — Scan & Pay</h3>
            <div class="upi-id">UPI ID: <?= GPAY_UPI_ID ?></div>
            <div class="qr-code-img">
                <?php if (file_exists(__DIR__ . '/' . QR_GPAY)): ?>
                    <img src="<?= QR_GPAY ?>" alt="GPay QR Code">
                <?php else: ?>
                    <div style="text-align:center;padding:20px;">
                        <div style="font-size:3rem;margin-bottom:10px;">📱</div>
                        <p style="font-size:0.8rem;color:#888;">GPay QR Code<br><small>Upload qr_gpay.png to assets/images/</small></p>
                        <div style="margin-top:10px;padding:8px;background:#e8eaf6;border-radius:6px;font-size:0.75rem;color:#1a237e;font-weight:600;">
                            UPI: <?= GPAY_UPI_ID ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="payment-steps">
                <h4>📋 How to Pay via GPay:</h4>
                <ol>
                    <li>Open Google Pay app on your phone</li>
                    <li>Tap "Scan QR" or "Pay" button</li>
                    <li>Scan the QR code above OR enter UPI ID: <strong><?= GPAY_UPI_ID ?></strong></li>
                    <li>Enter amount: <strong>₹4,999</strong></li>
                    <li>Add note: <strong>ML Hack FEB2601 - Your Name</strong></li>
                    <li>Complete the payment and take a screenshot</li>
                    <li>Submit the screenshot below</li>
                </ol>
            </div>
        </div>

        <div id="qr-phonepe" class="qr-display">
            <h3>💜 PhonePe — Scan & Pay</h3>
            <div class="upi-id">UPI ID: <?= PHONEPE_UPI_ID ?></div>
            <div class="qr-code-img">
                <?php if (file_exists(__DIR__ . '/' . QR_PHONEPE)): ?>
                    <img src="<?= QR_PHONEPE ?>" alt="PhonePe QR Code">
                <?php else: ?>
                    <div style="text-align:center;padding:20px;">
                        <div style="font-size:3rem;margin-bottom:10px;">💜</div>
                        <p style="font-size:0.8rem;color:#888;">PhonePe QR Code<br><small>Upload qr_phonepe.png to assets/images/</small></p>
                        <div style="margin-top:10px;padding:8px;background:#f3e5f5;border-radius:6px;font-size:0.75rem;color:#6a1b9a;font-weight:600;">
                            UPI: <?= PHONEPE_UPI_ID ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="payment-steps">
                <h4>📋 How to Pay via PhonePe:</h4>
                <ol>
                    <li>Open PhonePe app on your phone</li>
                    <li>Tap "Scan QR" on the home screen</li>
                    <li>Scan the QR code above OR enter UPI ID: <strong><?= PHONEPE_UPI_ID ?></strong></li>
                    <li>Enter amount: <strong>₹4,999</strong></li>
                    <li>Add note: <strong>ML Hack FEB2601 - Your Name</strong></li>
                    <li>Complete the payment and take a screenshot</li>
                    <li>Submit the screenshot below</li>
                </ol>
            </div>
        </div>

        <!-- STEP 3: Submit Payment Proof -->
        <div id="payment-form-section" style="display:none;">
            <h3 style="font-size:1rem;font-weight:700;color:#1a237e;margin:24px 0 16px;">
                Step 3: Submit Payment Confirmation
            </h3>

            <div class="form-section">
                <div style="background:#fff8e1;border-left:4px solid #f57f17;padding:14px 18px;font-size:0.85rem;color:#555;">
                    ⚠️ <strong>Important:</strong> Please submit your payment details within 24 hours of payment.
                    Your enrollment will be confirmed after verification.
                </div>

                <div class="form-body">
                    <form id="paymentForm" action="guru_payment_process.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(bin2hex(random_bytes(16))) ?>">
                        <input type="hidden" name="program_id" value="<?= $program ? $program['program_id'] : 1 ?>">
                        <input type="hidden" name="payment_method" id="payment_method_input" value="">

                        <?php if (!$isLoggedIn): ?>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="pay_name">Your Full Name <span class="required">*</span></label>
                                    <input type="text" id="pay_name" name="pay_name" class="form-control"
                                           placeholder="As registered" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="pay_email">Registered Email <span class="required">*</span></label>
                                    <input type="email" id="pay_email" name="pay_email" class="form-control"
                                           placeholder="Email used during registration" required>
                                </div>
                            </div>
                        <?php else: ?>
                            <div style="background:#e8f5e9;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:0.85rem;color:#2e7d32;">
                                ✅ Logged in as: <strong><?= htmlspecialchars($student['full_name']) ?></strong>
                                (<?= htmlspecialchars($student['email']) ?>)
                            </div>
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="upi_transaction_id">UPI Transaction ID <span class="required">*</span></label>
                                <input type="text" id="upi_transaction_id" name="upi_transaction_id" class="form-control"
                                       placeholder="e.g., 123456789012" required>
                                <span class="form-hint">Found in your payment app after successful payment</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="payment_date">Payment Date & Time <span class="required">*</span></label>
                                <input type="datetime-local" id="payment_date" name="payment_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom:20px;">
                            <label class="form-label" for="payment_screenshot">Payment Screenshot <span class="required">*</span></label>
                            <input type="file" id="payment_screenshot" name="payment_screenshot" class="form-control"
                                   accept="image/jpeg,image/png,image/gif,image/webp" required>
                            <span class="form-hint">Upload screenshot from GPay/PhonePe showing successful payment (Max 5MB, JPG/PNG)</span>
                        </div>

                        <div class="form-group" style="margin-bottom:24px;">
                            <label class="form-label" for="pay_remarks">Additional Notes</label>
                            <textarea id="pay_remarks" name="pay_remarks" class="form-control" rows="2"
                                      placeholder="Any additional information..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-block btn-lg">
                            📤 Submit Payment for Verification
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

<?php endif; ?>

<!-- PAYMENT FAQ -->
<div class="card mt-20">
    <div class="card-header">
        <span class="card-icon">❓</span>
        <h3>Payment FAQ</h3>
    </div>
    <div class="card-body">
        <?php
        $faqs = [
            ['Q: Is the payment secure?', 'A: Yes! We use UPI (GPay/PhonePe) which is RBI-regulated and completely secure. We never store your payment credentials.'],
            ['Q: When will my enrollment be confirmed?', 'A: After you submit payment proof, our team verifies it within 24 hours and sends confirmation to your email.'],
            ['Q: What if my payment fails?', 'A: If payment fails, no amount is deducted. Try again or contact us at ' . SITE_EMAIL],
            ['Q: Can I get a refund?', 'A: Refund requests are accepted up to 7 days before the program start date. Contact us at ' . SITE_EMAIL],
            ['Q: I paid but didn\'t receive confirmation?', 'A: Submit your payment screenshot using the form above. Our team will verify and confirm within 24 hours.'],
        ];
        foreach ($faqs as [$q, $a]): ?>
            <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #f0f0f0;">
                <strong style="font-size:0.88rem;color:#1a237e;"><?= $q ?></strong>
                <p style="font-size:0.82rem;color:#555;margin-top:4px;"><?= $a ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function selectPayment(method) {
    // Reset cards
    document.getElementById('card-gpay').classList.remove('selected');
    document.getElementById('card-phonepe').classList.remove('selected');
    document.getElementById('qr-gpay').classList.remove('visible');
    document.getElementById('qr-phonepe').classList.remove('visible');

    // Select chosen
    document.getElementById('card-' + method).classList.add('selected');
    document.getElementById('qr-' + method).classList.add('visible');
    document.getElementById('payment_method_input').value = method === 'gpay' ? 'GPay' : 'PhonePe';

    // Show form
    document.getElementById('payment-form-section').style.display = 'block';

    // Scroll to QR
    document.getElementById('qr-' + method).scrollIntoView({behavior: 'smooth', block: 'start'});
}
</script>
