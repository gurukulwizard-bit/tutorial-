-- ============================================================
-- Gurukul Wizard ML Hack - Database Schema
-- Database: guruDB
-- Program Code: FEB2601
-- ============================================================

CREATE DATABASE IF NOT EXISTS guruDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE guruDB;

-- ============================================================
-- Table: guru_programs
-- Stores program/course information
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_programs (
    program_id      INT AUTO_INCREMENT PRIMARY KEY,
    program_code    VARCHAR(20) NOT NULL UNIQUE,
    program_name    VARCHAR(200) NOT NULL,
    description     TEXT,
    start_date      DATE,
    end_date        DATE,
    duration_weeks  INT DEFAULT 12,
    fee_amount      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    currency        VARCHAR(5) DEFAULT 'INR',
    max_students    INT DEFAULT 30,
    zoom_link       VARCHAR(500),
    schedule_info   TEXT,
    is_active       TINYINT(1) DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Table: guru_students
-- Stores enrolled student information
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_students (
    student_id      INT AUTO_INCREMENT PRIMARY KEY,
    student_code    VARCHAR(20) NOT NULL UNIQUE,
    full_name       VARCHAR(150) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    phone           VARCHAR(20) NOT NULL,
    whatsapp        VARCHAR(20),
    date_of_birth   DATE,
    gender          ENUM('Male','Female','Other','Prefer not to say'),
    education       VARCHAR(200),
    occupation      VARCHAR(200),
    city            VARCHAR(100),
    state           VARCHAR(100),
    country         VARCHAR(100) DEFAULT 'India',
    experience_level ENUM('Beginner','Some Experience','Intermediate','Advanced') DEFAULT 'Beginner',
    python_knowledge ENUM('None','Basic','Intermediate','Advanced') DEFAULT 'None',
    math_background  ENUM('Basic','Intermediate','Advanced') DEFAULT 'Basic',
    motivation      TEXT,
    how_heard       VARCHAR(200),
    program_id      INT,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    enrollment_status ENUM('Pending','Confirmed','Cancelled','Completed') DEFAULT 'Pending',
    password_hash   VARCHAR(255),
    profile_photo   VARCHAR(300),
    is_active       TINYINT(1) DEFAULT 1,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES guru_programs(program_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Table: guru_payments
-- Stores payment transactions
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_payments (
    payment_id          INT AUTO_INCREMENT PRIMARY KEY,
    payment_ref         VARCHAR(50) NOT NULL UNIQUE,
    student_id          INT NOT NULL,
    program_id          INT NOT NULL,
    amount              DECIMAL(10,2) NOT NULL,
    currency            VARCHAR(5) DEFAULT 'INR',
    payment_method      ENUM('GPay','PhonePe','UPI','Bank Transfer','Other') NOT NULL,
    upi_transaction_id  VARCHAR(100),
    payment_screenshot  VARCHAR(300),
    payment_date        DATETIME,
    payment_status      ENUM('Pending','Submitted','Verified','Failed','Refunded') DEFAULT 'Pending',
    verified_by         INT,
    verified_at         DATETIME,
    remarks             TEXT,
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES guru_students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (program_id) REFERENCES guru_programs(program_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: guru_curriculum
-- Stores course modules and lessons
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_curriculum (
    curriculum_id   INT AUTO_INCREMENT PRIMARY KEY,
    program_id      INT NOT NULL,
    module_number   INT NOT NULL,
    module_title    VARCHAR(200) NOT NULL,
    module_desc     TEXT,
    week_number     INT,
    topics          TEXT,
    learning_outcomes TEXT,
    resources       TEXT,
    zoom_session_date DATETIME,
    is_published    TINYINT(1) DEFAULT 1,
    sort_order      INT DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (program_id) REFERENCES guru_programs(program_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: guru_attendance
-- Tracks student attendance per session
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_attendance (
    attendance_id   INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    curriculum_id   INT NOT NULL,
    program_id      INT NOT NULL,
    session_date    DATE NOT NULL,
    status          ENUM('Present','Absent','Late','Excused') DEFAULT 'Absent',
    join_time       TIME,
    leave_time      TIME,
    duration_mins   INT DEFAULT 0,
    notes           TEXT,
    marked_by       INT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_attendance (student_id, curriculum_id),
    FOREIGN KEY (student_id) REFERENCES guru_students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (curriculum_id) REFERENCES guru_curriculum(curriculum_id) ON DELETE CASCADE,
    FOREIGN KEY (program_id) REFERENCES guru_programs(program_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: guru_admins
-- Admin users for managing the platform
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_admins (
    admin_id        INT AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50) NOT NULL UNIQUE,
    email           VARCHAR(150) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    full_name       VARCHAR(150),
    role            ENUM('Super Admin','Admin','Instructor') DEFAULT 'Admin',
    is_active       TINYINT(1) DEFAULT 1,
    last_login      DATETIME,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Table: guru_sessions
-- Student login sessions
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_sessions (
    session_id      VARCHAR(128) PRIMARY KEY,
    student_id      INT NOT NULL,
    ip_address      VARCHAR(45),
    user_agent      TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at      DATETIME,
    FOREIGN KEY (student_id) REFERENCES guru_students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: guru_notifications
-- System notifications for students
-- ============================================================
CREATE TABLE IF NOT EXISTS guru_notifications (
    notif_id        INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT,
    title           VARCHAR(200) NOT NULL,
    message         TEXT NOT NULL,
    type            ENUM('Info','Payment','Attendance','Session','Alert') DEFAULT 'Info',
    is_read         TINYINT(1) DEFAULT 0,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES guru_students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA: Program FEB2601
-- ============================================================
INSERT INTO guru_programs (
    program_code, program_name, description, start_date, end_date,
    duration_weeks, fee_amount, currency, max_students, schedule_info, is_active
) VALUES (
    'FEB2601',
    'ML Hack - Machine Learning Bootcamp',
    'A comprehensive hands-on Machine Learning program from Beginners to Intermediate level. Learn Python, Data Science, and ML algorithms through live Zoom sessions with real-world projects.',
    '2026-03-01',
    '2026-05-31',
    12,
    4999.00,
    'INR',
    30,
    'Live Zoom Sessions: Every Saturday & Sunday, 10:00 AM - 12:00 PM IST',
    1
);

-- ============================================================
-- SEED DATA: ML Hack Curriculum Modules
-- ============================================================
INSERT INTO guru_curriculum (program_id, module_number, module_title, module_desc, week_number, topics, learning_outcomes, sort_order) VALUES

(1, 1, 'Python Foundations for ML', 
'Master Python programming essentials needed for Machine Learning',
1,
'Python setup & environment, Variables & data types, Lists, tuples, dictionaries, Control flow (if/else, loops), Functions & modules, File handling basics',
'Write Python scripts, understand data structures, create reusable functions',
1),

(1, 2, 'NumPy & Data Manipulation',
'Learn numerical computing with NumPy arrays',
2,
'NumPy arrays & operations, Array indexing & slicing, Mathematical operations, Broadcasting, Random number generation, Performance optimization',
'Perform efficient numerical computations, manipulate multi-dimensional arrays',
2),

(1, 3, 'Pandas for Data Analysis',
'Master data manipulation and analysis with Pandas',
3,
'DataFrames & Series, Loading CSV/Excel data, Data cleaning & preprocessing, Filtering & grouping, Merging & joining datasets, Exploratory Data Analysis (EDA)',
'Clean and analyze real-world datasets, perform EDA',
3),

(1, 4, 'Data Visualization',
'Create compelling visualizations with Matplotlib and Seaborn',
4,
'Matplotlib basics, Line, bar, scatter plots, Seaborn statistical plots, Heatmaps & correlation matrices, Interactive plots with Plotly, Dashboard basics',
'Visualize data patterns, create publication-quality charts',
4),

(1, 5, 'Statistics & Probability for ML',
'Build the mathematical foundation for Machine Learning',
5,
'Descriptive statistics, Probability distributions, Normal distribution, Hypothesis testing, Correlation & covariance, Central Limit Theorem',
'Apply statistical concepts to ML problems, interpret model results',
5),

(1, 6, 'Introduction to Machine Learning',
'Understand ML concepts, types, and workflow',
6,
'What is Machine Learning?, Supervised vs Unsupervised learning, ML workflow & pipeline, Train/Test split, Cross-validation, Overfitting & underfitting, Scikit-learn introduction',
'Understand ML fundamentals, set up ML pipelines',
6),

(1, 7, 'Linear & Logistic Regression',
'Master the foundational ML algorithms',
7,
'Simple & Multiple Linear Regression, Gradient Descent, Cost functions, Logistic Regression, Binary classification, Evaluation metrics (Accuracy, Precision, Recall, F1)',
'Build regression and classification models, evaluate performance',
7),

(1, 8, 'Decision Trees & Random Forests',
'Learn tree-based ensemble methods',
8,
'Decision Tree algorithm, Gini impurity & entropy, Pruning techniques, Random Forest ensemble, Bagging & Boosting concepts, Feature importance',
'Build and tune tree-based models, understand ensemble methods',
8),

(1, 9, 'Support Vector Machines & KNN',
'Explore powerful classification algorithms',
9,
'SVM concepts & kernels, Hyperplane & margin, K-Nearest Neighbors, Distance metrics, Choosing K value, Comparison of classifiers',
'Apply SVM and KNN to classification problems',
9),

(1, 10, 'Unsupervised Learning & Clustering',
'Discover patterns in unlabeled data',
10,
'K-Means clustering, Hierarchical clustering, DBSCAN, Dimensionality reduction, PCA (Principal Component Analysis), t-SNE visualization',
'Apply clustering algorithms, reduce dimensionality',
10),

(1, 11, 'Natural Language Processing Basics',
'Introduction to text data processing',
11,
'Text preprocessing, Tokenization & stemming, TF-IDF vectorization, Sentiment analysis, Text classification, Introduction to word embeddings',
'Process text data, build basic NLP models',
11),

(1, 12, 'Capstone Project & Deployment',
'Build and deploy a complete ML project',
12,
'End-to-end ML project, Model selection & tuning, Flask API for ML models, Streamlit web apps, Model deployment basics, Portfolio presentation',
'Deploy a working ML application, present to peers',
12);

-- ============================================================
-- SEED DATA: Default Admin
-- Password: Admin@123 (change immediately!)
-- ============================================================
INSERT INTO guru_admins (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@gurukul.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Gurukul Admin', 'Super Admin');

-- ============================================================
-- Indexes for performance
-- ============================================================
CREATE INDEX idx_students_email ON guru_students(email);
CREATE INDEX idx_students_program ON guru_students(program_id);
CREATE INDEX idx_payments_student ON guru_payments(student_id);
CREATE INDEX idx_payments_status ON guru_payments(payment_status);
CREATE INDEX idx_attendance_student ON guru_attendance(student_id);
CREATE INDEX idx_attendance_date ON guru_attendance(session_date);
CREATE INDEX idx_curriculum_program ON guru_curriculum(program_id);
