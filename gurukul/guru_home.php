<?php
/**
 * Gurukul Wizard - Home / Introduction Section
 * Middle column content for the home page
 */
?>

<!-- HERO BANNER -->
<div class="hero-banner">
    <div class="hero-tag">🎓 Now Enrolling &bull; Program FEB2601</div>
    <h2>Master <span>Machine Learning</span><br>From Zero to Hero</h2>
    <p>
        Join our live, instructor-led Machine Learning bootcamp. Learn Python, Data Science,
        and ML algorithms through hands-on projects and real-world applications — all via
        interactive Zoom sessions.
    </p>

    <div class="hero-stats">
        <div class="hero-stat">
            <span class="stat-num">12</span>
            <span class="stat-label">Modules</span>
        </div>
        <div class="hero-stat">
            <span class="stat-num">24</span>
            <span class="stat-label">Live Sessions</span>
        </div>
        <div class="hero-stat">
            <span class="stat-num">30</span>
            <span class="stat-label">Max Students</span>
        </div>
        <div class="hero-stat">
            <span class="stat-num">3</span>
            <span class="stat-label">Months</span>
        </div>
    </div>

    <div class="hero-cta">
        <a href="#" class="btn btn-primary btn-lg" onclick="showSection('enrollment');return false;">
            🚀 Enroll Now — ₹4,999
        </a>
        <a href="#" class="btn btn-outline btn-lg" onclick="showSection('program');return false;">
            📚 View Curriculum
        </a>
    </div>
</div>

<!-- QUICK INFO CARDS -->
<div class="info-grid">
    <div class="info-card blue">
        <div class="info-card-icon">📅</div>
        <div class="info-card-content">
            <h4>Program Starts</h4>
            <div class="value">Mar 2026</div>
            <div class="sub">Code: FEB2601</div>
        </div>
    </div>
    <div class="info-card green">
        <div class="info-card-icon">⏰</div>
        <div class="info-card-content">
            <h4>Schedule</h4>
            <div class="value" style="font-size:1rem;">Sat &amp; Sun</div>
            <div class="sub">10:00 AM – 12:00 PM IST</div>
        </div>
    </div>
    <div class="info-card orange">
        <div class="info-card-icon">💰</div>
        <div class="info-card-content">
            <h4>Tuition Fee</h4>
            <div class="value">₹4,999</div>
            <div class="sub">One-time payment</div>
        </div>
    </div>
    <div class="info-card purple">
        <div class="info-card-icon">🎯</div>
        <div class="info-card-content">
            <h4>Level</h4>
            <div class="value" style="font-size:1rem;">Beginner+</div>
            <div class="sub">No prior ML needed</div>
        </div>
    </div>
</div>

<!-- ABOUT THE PROGRAM -->
<div class="card mb-30">
    <div class="card-header">
        <span class="card-icon">🧠</span>
        <h3>About the ML Hack Program</h3>
    </div>
    <div class="card-body">
        <p style="color:#444;line-height:1.8;margin-bottom:16px;">
            <strong>Gurukul Wizard ML Hack</strong> is a carefully crafted, live online Machine Learning
            program designed for aspiring data scientists, developers, and curious minds who want to
            break into the world of Artificial Intelligence.
        </p>
        <p style="color:#444;line-height:1.8;margin-bottom:16px;">
            Unlike pre-recorded courses, every session is <strong>live on Zoom</strong> — you interact
            directly with the instructor, ask questions in real-time, and collaborate with fellow learners.
            Our <em>Gurukul</em> (traditional Indian learning) philosophy means personalized attention
            and a community-first approach.
        </p>
        <p style="color:#444;line-height:1.8;">
            Over <strong>12 structured modules</strong> spanning 3 months, you'll go from Python basics
            to building and deploying real ML models. By the end, you'll have a portfolio project
            ready to showcase to employers.
        </p>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-top:24px;">
            <div style="background:#f8f9ff;border-radius:10px;padding:16px;border-left:3px solid #1a237e;">
                <div style="font-size:1.5rem;margin-bottom:6px;">🐍</div>
                <strong style="font-size:0.9rem;">Python First</strong>
                <p style="font-size:0.8rem;color:#666;margin-top:4px;">Start from scratch with Python — no prior programming needed</p>
            </div>
            <div style="background:#f8f9ff;border-radius:10px;padding:16px;border-left:3px solid #2e7d32;">
                <div style="font-size:1.5rem;margin-bottom:6px;">🔬</div>
                <strong style="font-size:0.9rem;">Hands-On Projects</strong>
                <p style="font-size:0.8rem;color:#666;margin-top:4px;">Build real projects with real datasets every week</p>
            </div>
            <div style="background:#f8f9ff;border-radius:10px;padding:16px;border-left:3px solid #e65100;">
                <div style="font-size:1.5rem;margin-bottom:6px;">📹</div>
                <strong style="font-size:0.9rem;">Live Zoom Sessions</strong>
                <p style="font-size:0.8rem;color:#666;margin-top:4px;">Interactive live classes — ask questions, get answers instantly</p>
            </div>
            <div style="background:#f8f9ff;border-radius:10px;padding:16px;border-left:3px solid #6a1b9a;">
                <div style="font-size:1.5rem;margin-bottom:6px;">🏆</div>
                <strong style="font-size:0.9rem;">Certificate</strong>
                <p style="font-size:0.8rem;color:#666;margin-top:4px;">Earn a Gurukul Wizard completion certificate</p>
            </div>
        </div>
    </div>
</div>

<!-- WHAT YOU'LL LEARN -->
<div class="card mb-30">
    <div class="card-header">
        <span class="card-icon">✅</span>
        <h3>What You'll Learn</h3>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:10px;">
            <?php
            $learnings = [
                '🐍 Python programming from scratch',
                '📊 Data analysis with Pandas & NumPy',
                '📈 Data visualization with Matplotlib',
                '📐 Statistics & probability for ML',
                '🤖 Supervised & unsupervised learning',
                '🌲 Decision Trees & Random Forests',
                '🔵 Support Vector Machines (SVM)',
                '🔤 Natural Language Processing basics',
                '🧮 Linear & Logistic Regression',
                '🔍 K-Means & Clustering algorithms',
                '📉 Dimensionality reduction (PCA)',
                '🚀 Model deployment with Flask/Streamlit',
            ];
            foreach ($learnings as $item): ?>
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8f9ff;border-radius:8px;">
                    <span style="font-size:0.88rem;color:#333;"><?= $item ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- WHO IS THIS FOR -->
<div class="card mb-30">
    <div class="card-header">
        <span class="card-icon">👥</span>
        <h3>Who Is This Program For?</h3>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
            <?php
            $audience = [
                ['icon'=>'🎓','title'=>'Students','desc'=>'Engineering, Science, or any graduate wanting to enter AI/ML field'],
                ['icon'=>'💼','title'=>'Working Professionals','desc'=>'IT professionals looking to upskill and transition to Data Science'],
                ['icon'=>'🏢','title'=>'Business Analysts','desc'=>'Analysts wanting to add ML skills to their data toolkit'],
                ['icon'=>'🔬','title'=>'Researchers','desc'=>'Researchers wanting to apply ML to their domain problems'],
                ['icon'=>'🚀','title'=>'Entrepreneurs','desc'=>'Startup founders wanting to understand AI for their products'],
                ['icon'=>'🌟','title'=>'Career Changers','desc'=>'Anyone passionate about AI/ML regardless of background'],
            ];
            foreach ($audience as $a): ?>
                <div style="text-align:center;padding:20px 16px;background:#f8f9ff;border-radius:10px;">
                    <div style="font-size:2rem;margin-bottom:8px;"><?= $a['icon'] ?></div>
                    <strong style="font-size:0.9rem;color:#1a237e;"><?= $a['title'] ?></strong>
                    <p style="font-size:0.78rem;color:#666;margin-top:6px;line-height:1.5;"><?= $a['desc'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- PROGRAM HIGHLIGHTS -->
<div class="card mb-30">
    <div class="card-header">
        <span class="card-icon">⭐</span>
        <h3>Program Highlights</h3>
    </div>
    <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:14px;">
            <?php
            $highlights = [
                ['icon'=>'📹','title'=>'24 Live Zoom Sessions','desc'=>'2 sessions per week, every Saturday & Sunday, 10 AM – 12 PM IST'],
                ['icon'=>'📁','title'=>'Study Materials Included','desc'=>'Slides, code notebooks, datasets, and reference materials provided'],
                ['icon'=>'💬','title'=>'WhatsApp Study Group','desc'=>'Dedicated group for doubt clearing, peer learning, and announcements'],
                ['icon'=>'🔁','title'=>'Session Recordings','desc'=>'Miss a class? All sessions are recorded and shared within 24 hours'],
                ['icon'=>'🧑‍💻','title'=>'Capstone Project','desc'=>'Build a complete ML project from scratch and deploy it online'],
                ['icon'=>'📜','title'=>'Completion Certificate','desc'=>'Receive a Gurukul Wizard certificate upon successful completion'],
                ['icon'=>'🤝','title'=>'Small Batch Size','desc'=>'Maximum 30 students for personalized attention and interaction'],
            ];
            foreach ($highlights as $h): ?>
                <div style="display:flex;align-items:flex-start;gap:14px;padding:14px;background:#f8f9ff;border-radius:10px;">
                    <div style="font-size:1.6rem;flex-shrink:0;"><?= $h['icon'] ?></div>
                    <div>
                        <strong style="font-size:0.9rem;color:#1a237e;"><?= $h['title'] ?></strong>
                        <p style="font-size:0.82rem;color:#555;margin-top:3px;"><?= $h['desc'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- CALL TO ACTION -->
<div style="background:linear-gradient(135deg,#1a237e,#3949ab);border-radius:12px;padding:40px;text-align:center;color:white;margin-bottom:30px;">
    <h2 style="font-size:1.8rem;font-weight:900;margin-bottom:12px;">Ready to Start Your ML Journey?</h2>
    <p style="opacity:0.85;margin-bottom:24px;font-size:0.95rem;">
        Limited seats available. Enroll now and secure your spot in the ML Hack FEB2601 batch.
    </p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="#" class="btn btn-primary btn-lg" onclick="showSection('enrollment');return false;">
            📝 Register Now
        </a>
        <a href="#" class="btn btn-outline btn-lg" onclick="showSection('program');return false;">
            📚 View Full Curriculum
        </a>
    </div>
    <p style="margin-top:16px;font-size:0.8rem;opacity:0.65;">
        Questions? Email us at <a href="mailto:<?= SITE_EMAIL ?>" style="color:#ffa040;"><?= SITE_EMAIL ?></a>
        or call <a href="tel:<?= SITE_PHONE ?>" style="color:#ffa040;"><?= SITE_PHONE ?></a>
    </p>
</div>
