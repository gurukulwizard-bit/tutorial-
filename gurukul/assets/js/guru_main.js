/**
 * Gurukul Wizard ML Hack - Main JavaScript
 * Program Code: FEB2601
 */

// ============================================================
// SECTION NAVIGATION
// ============================================================
function showSection(sectionName) {
    // Hide all sections
    document.querySelectorAll('.content-section').forEach(function(sec) {
        sec.classList.remove('active');
    });

    // Show target section
    var target = document.getElementById('section-' + sectionName);
    if (target) {
        target.classList.add('active');
    }

    // Update nav items
    document.querySelectorAll('.nav-item').forEach(function(item) {
        item.classList.remove('active');
    });

    // Find and activate matching nav item
    document.querySelectorAll('.nav-item').forEach(function(item) {
        var href = item.getAttribute('href');
        if (href && href.includes('section=' + sectionName)) {
            item.classList.add('active');
        }
    });

    // Update URL without reload
    if (history.pushState) {
        history.pushState(null, null, '?section=' + sectionName);
    }

    // Close sidebar on mobile
    closeSidebar();

    // Scroll to top of content
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ============================================================
// SIDEBAR TOGGLE (Mobile)
// ============================================================
function toggleSidebar() {
    var sidebar  = document.getElementById('sidebar');
    var overlay  = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('open');
}

function closeSidebar() {
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('open');
}

// ============================================================
// MODULE ACCORDION
// ============================================================
function toggleModule(moduleNum) {
    var item = document.getElementById('module-' + moduleNum);
    if (!item) return;
    item.classList.toggle('open');
}

// ============================================================
// FORM VALIDATION
// ============================================================
function validateEnrollmentForm() {
    var isValid = true;

    // Clear previous errors
    document.querySelectorAll('.form-error').forEach(function(el) {
        el.textContent = '';
    });
    document.querySelectorAll('.form-control').forEach(function(el) {
        el.classList.remove('error');
    });

    // Full name
    var fullName = document.getElementById('full_name');
    if (fullName && fullName.value.trim().length < 3) {
        showFieldError('full_name', 'err_full_name', 'Full name must be at least 3 characters');
        isValid = false;
    }

    // Email
    var email = document.getElementById('email');
    if (email) {
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value.trim())) {
            showFieldError('email', 'err_email', 'Please enter a valid email address');
            isValid = false;
        }
    }

    // Phone
    var phone = document.getElementById('phone');
    if (phone) {
        var phoneClean = phone.value.replace(/\D/g, '');
        if (!/^[6-9]\d{9}$/.test(phoneClean)) {
            showFieldError('phone', 'err_phone', 'Please enter a valid 10-digit Indian mobile number');
            isValid = false;
        }
    }

    // Education
    var education = document.getElementById('education');
    if (education && !education.value) {
        showFieldError('education', 'err_education', 'Please select your education level');
        isValid = false;
    }

    // City
    var city = document.getElementById('city');
    if (city && city.value.trim().length < 2) {
        showFieldError('city', 'err_city', 'Please enter your city');
        isValid = false;
    }

    // Experience level
    var expLevel = document.getElementById('experience_level');
    if (expLevel && !expLevel.value) {
        showFieldError('experience_level', 'err_experience_level', 'Please select your experience level');
        isValid = false;
    }

    // Password
    var password = document.getElementById('password');
    if (password && password.value.length < 8) {
        showFieldError('password', 'err_password', 'Password must be at least 8 characters');
        isValid = false;
    }

    // Confirm password
    var confirmPass = document.getElementById('confirm_password');
    if (confirmPass && password && confirmPass.value !== password.value) {
        showFieldError('confirm_password', 'err_confirm_password', 'Passwords do not match');
        isValid = false;
    }

    // Terms
    var terms = document.getElementById('agree_terms');
    if (terms && !terms.checked) {
        var errTerms = document.getElementById('err_terms');
        if (errTerms) errTerms.textContent = 'You must agree to the Terms & Conditions';
        isValid = false;
    }

    return isValid;
}

function showFieldError(fieldId, errId, message) {
    var field = document.getElementById(fieldId);
    var errEl = document.getElementById(errId);
    if (field) field.classList.add('error');
    if (errEl) errEl.textContent = message;
}

// ============================================================
// PROGRESS BAR ANIMATION
// ============================================================
function animateProgressBars() {
    document.querySelectorAll('.progress-bar').forEach(function(bar) {
        var targetWidth = bar.style.width;
        bar.style.width = '0%';
        setTimeout(function() {
            bar.style.width = targetWidth;
        }, 300);
    });
}

// ============================================================
// PHONE NUMBER FORMATTING
// ============================================================
function formatPhone(input) {
    var val = input.value.replace(/\D/g, '');
    if (val.length > 10) val = val.substring(0, 10);
    input.value = val;
}

// ============================================================
// COPY UPI ID
// ============================================================
function copyUpiId(upiId) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(upiId).then(function() {
            showToast('UPI ID copied: ' + upiId);
        });
    } else {
        var el = document.createElement('textarea');
        el.value = upiId;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        showToast('UPI ID copied!');
    }
}

// ============================================================
// TOAST NOTIFICATION
// ============================================================
function showToast(message, type) {
    type = type || 'success';
    var toast = document.createElement('div');
    toast.style.cssText = [
        'position:fixed', 'bottom:24px', 'right:24px', 'z-index:9999',
        'background:' + (type === 'success' ? '#2e7d32' : '#c62828'),
        'color:white', 'padding:12px 20px', 'border-radius:8px',
        'font-size:0.88rem', 'font-weight:600', 'box-shadow:0 4px 20px rgba(0,0,0,0.3)',
        'animation:fadeIn 0.3s ease', 'max-width:300px'
    ].join(';');
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s ease';
        setTimeout(function() { document.body.removeChild(toast); }, 300);
    }, 3000);
}

// ============================================================
// INITIALIZE ON DOM READY
// ============================================================
document.addEventListener('DOMContentLoaded', function() {

    // Hamburger menu
    var hamburger = document.getElementById('hamburgerBtn');
    if (hamburger) {
        hamburger.addEventListener('click', toggleSidebar);
    }

    // Overlay click to close sidebar
    var overlay = document.getElementById('sidebarOverlay');
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    // Enrollment form validation
    var enrollForm = document.getElementById('enrollmentForm');
    if (enrollForm) {
        enrollForm.addEventListener('submit', function(e) {
            if (!validateEnrollmentForm()) {
                e.preventDefault();
                // Scroll to first error
                var firstError = document.querySelector('.form-control.error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            } else {
                var btn = document.getElementById('submitBtn');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = '⏳ Submitting...';
                }
            }
        });
    }

    // Phone number formatting
    var phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(function(input) {
        input.addEventListener('input', function() { formatPhone(this); });
    });

    // Animate progress bars when attendance section is shown
    var attendSection = document.getElementById('section-attendance');
    if (attendSection && attendSection.classList.contains('active')) {
        setTimeout(animateProgressBars, 500);
    }

    // Handle browser back/forward
    window.addEventListener('popstate', function() {
        var params = new URLSearchParams(window.location.search);
        var section = params.get('section') || 'home';
        showSection(section);
    });

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(function() { alert.style.display = 'none'; }, 500);
        }, 5000);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

});
