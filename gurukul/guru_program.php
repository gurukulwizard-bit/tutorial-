<?php
/**
 * Gurukul Wizard - Program Module / Curriculum Page
 * ML Hack - Standard Curriculum from Beginners to Intermediate
 */
if (!isset($program)) {
    require_once __DIR__ . '/guru_db_connect.php';
    $program = getProgramDetails();
    $curriculum = $program ? getCurriculum($program['program_id']) : [];
}
?>

<!-- PAGE HEADER -->
<div style="margin-bottom:24px;">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
        <div style="width:48px;height:48px;background:linear-gradient(135deg,#1565c0,#42a5f5);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;">🤖</div>
        <div>
            <h2 style="font-size:1.5rem;font-weight:800;color:#1a237e;">ML Hack Program Module</h2>
            <p style="font-size:0.85rem;color:#666;">Program Code: FEB2601 &bull; 12 Modules &bull; Beginner to Intermediate</p>
        </div>
    </div>
</div>

<!-- PROGRAM OVERVIEW CARDS -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:28px;">
    <div style="background:linear-gradient(135deg,#1565c0,#42a5f5);color:white;border-radius:12px;padding:20px;text-align:center;">
        <div style="font-size:2rem;font-weight:900;">12</div>
        <div style="font-size:0.78rem;opacity:0.85;margin-top:4px;">Modules</div>
    </div>
    <div style="background:linear-gradient(135deg,#2e7d32,#66bb6a);color:white;border-radius:12px;padding:20px;text-align:center;">
        <div style="font-size:2rem;font-weight:900;">24</div>
        <div style="font-size:0.78rem;opacity:0.85;margin-top:4px;">Live Sessions</div>
    </div>
    <div style="background:linear-gradient(135deg,#e65100,#ffa726);color:white;border-radius:12px;padding:20px;text-align:center;">
        <div style="font-size:2rem;font-weight:900;">3</div>
        <div style="font-size:0.78rem;opacity:0.85;margin-top:4px;">Months</div>
    </div>
    <div style="background:linear-gradient(135deg,#6a1b9a,#ab47bc);color:white;border-radius:12px;padding:20px;text-align:center;">
        <div style="font-size:2rem;font-weight:900;">∞</div>
        <div style="font-size:0.78rem;opacity:0.85;margin-top:4px;">Projects</div>
    </div>
</div>

<!-- LEARNING PATH BANNER -->
<div style="background:#f8f9ff;border:2px solid #e8eaf6;border-radius:12px;padding:20px;margin-bottom:28px;">
    <h3 style="font-size:1rem;font-weight:700;color:#1a237e;margin-bottom:12px;">📍 Your Learning Path</h3>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <div style="background:#e3f2fd;color:#1565c0;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:600;">🐣 Python Basics</div>
        <div style="color:#999;font-size:1.2rem;">→</div>
        <div style="background:#e8f5e9;color:#2e7d32;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:600;">📊 Data Science</div>
        <div style="color:#999;font-size:1.2rem;">→</div>
        <div style="background:#fff3e0;color:#e65100;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:600;">🤖 ML Algorithms</div>
        <div style="color:#999;font-size:1.2rem;">→</div>
        <div style="background:#f3e5f5;color:#6a1b9a;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:600;">🔤 NLP Basics</div>
        <div style="color:#999;font-size:1.2rem;">→</div>
        <div style="background:linear-gradient(135deg,#1a237e,#3949ab);color:white;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:600;">🚀 Deploy & Showcase</div>
    </div>
</div>

<!-- CURRICULUM MODULES -->
<div style="margin-bottom:24px;">
    <h3 style="font-size:1.1rem;font-weight:700;color:#1a237e;margin-bottom:16px;">
        📚 Complete Curriculum — 12 Modules
    </h3>

    <?php if (!empty($curriculum)): ?>
        <div class="module-list">
            <?php foreach ($curriculum as $mod): ?>
                <div class="module-item" id="module-<?= $mod['module_number'] ?>">
                    <div class="module-header" onclick="toggleModule(<?= $mod['module_number'] ?>)">
                        <div class="module-num"><?= $mod['module_number'] ?></div>
                        <div class="module-info">
                            <h4><?= htmlspecialchars($mod['module_title']) ?></h4>
                            <span class="week-tag">📅 Week <?= $mod['week_number'] ?></span>
                        </div>
                        <span class="module-expand">▼</span>
                    </div>
                    <div class="module-body">
                        <p><?= htmlspecialchars($mod['module_desc']) ?></p>
                        <?php if ($mod['topics']): ?>
                            <strong style="font-size:0.82rem;color:#444;display:block;margin-top:12px;margin-bottom:8px;">Topics Covered:</strong>
                            <div class="topics-list">
                                <?php foreach (explode(',', $mod['topics']) as $topic): ?>
                                    <span class="topic-tag"><?= htmlspecialchars(trim($topic)) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($mod['learning_outcomes']): ?>
                            <div style="margin-top:14px;padding:12px;background:#e8f5e9;border-radius:8px;">
                                <strong style="font-size:0.8rem;color:#2e7d32;">🎯 Learning Outcomes:</strong>
                                <p style="font-size:0.8rem;color:#444;margin-top:4px;"><?= htmlspecialchars($mod['learning_outcomes']) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <!-- Static fallback curriculum if DB not connected -->
        <div class="module-list">
            <?php
            $staticModules = [
                [1, 'Python Foundations for ML', 'Week 1', 'Master Python programming essentials needed for Machine Learning',
                 'Python setup, Variables & data types, Lists/tuples/dicts, Control flow, Functions, File handling',
                 'Write Python scripts, understand data structures, create reusable functions'],
                [2, 'NumPy & Data Manipulation', 'Week 2', 'Learn numerical computing with NumPy arrays',
                 'NumPy arrays, Array indexing, Mathematical operations, Broadcasting, Random numbers',
                 'Perform efficient numerical computations, manipulate multi-dimensional arrays'],
                [3, 'Pandas for Data Analysis', 'Week 3', 'Master data manipulation and analysis with Pandas',
                 'DataFrames & Series, Loading CSV/Excel, Data cleaning, Filtering & grouping, EDA',
                 'Clean and analyze real-world datasets, perform exploratory data analysis'],
                [4, 'Data Visualization', 'Week 4', 'Create compelling visualizations with Matplotlib and Seaborn',
                 'Matplotlib basics, Line/bar/scatter plots, Seaborn plots, Heatmaps, Plotly',
                 'Visualize data patterns, create publication-quality charts'],
                [5, 'Statistics & Probability for ML', 'Week 5', 'Build the mathematical foundation for Machine Learning',
                 'Descriptive statistics, Probability distributions, Normal distribution, Hypothesis testing, Correlation',
                 'Apply statistical concepts to ML problems, interpret model results'],
                [6, 'Introduction to Machine Learning', 'Week 6', 'Understand ML concepts, types, and workflow',
                 'What is ML?, Supervised vs Unsupervised, ML pipeline, Train/Test split, Cross-validation, Scikit-learn',
                 'Understand ML fundamentals, set up ML pipelines'],
                [7, 'Linear & Logistic Regression', 'Week 7', 'Master the foundational ML algorithms',
                 'Linear Regression, Gradient Descent, Cost functions, Logistic Regression, Evaluation metrics',
                 'Build regression and classification models, evaluate performance'],
                [8, 'Decision Trees & Random Forests', 'Week 8', 'Learn tree-based ensemble methods',
                 'Decision Tree algorithm, Gini impurity, Pruning, Random Forest, Bagging & Boosting, Feature importance',
                 'Build and tune tree-based models, understand ensemble methods'],
                [9, 'Support Vector Machines & KNN', 'Week 9', 'Explore powerful classification algorithms',
                 'SVM concepts & kernels, Hyperplane & margin, K-Nearest Neighbors, Distance metrics',
                 'Apply SVM and KNN to classification problems'],
                [10, 'Unsupervised Learning & Clustering', 'Week 10', 'Discover patterns in unlabeled data',
                 'K-Means clustering, Hierarchical clustering, DBSCAN, PCA, t-SNE visualization',
                 'Apply clustering algorithms, reduce dimensionality'],
                [11, 'Natural Language Processing Basics', 'Week 11', 'Introduction to text data processing',
                 'Text preprocessing, Tokenization, TF-IDF, Sentiment analysis, Text classification',
                 'Process text data, build basic NLP models'],
                [12, 'Capstone Project & Deployment', 'Week 12', 'Build and deploy a complete ML project',
                 'End-to-end ML project, Model selection, Flask API, Streamlit web apps, Deployment',
                 'Deploy a working ML application, present to peers'],
            ];
            foreach ($staticModules as [$num, $title, $week, $desc, $topics, $outcomes]): ?>
                <div class="module-item" id="module-<?= $num ?>">
                    <div class="module-header" onclick="toggleModule(<?= $num ?>)">
                        <div class="module-num"><?= $num ?></div>
                        <div class="module-info">
                            <h4><?= $title ?></h4>
                            <span class="week-tag">📅 <?= $week ?></span>
                        </div>
                        <span class="module-expand">▼</span>
                    </div>
                    <div class="module-body">
                        <p><?= $desc ?></p>
                        <strong style="font-size:0.82rem;color:#444;display:block;margin-top:12px;margin-bottom:8px;">Topics Covered:</strong>
                        <div class="topics-list">
                            <?php foreach (explode(',', $topics) as $topic): ?>
                                <span class="topic-tag"><?= htmlspecialchars(trim($topic)) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div style="margin-top:14px;padding:12px;background:#e8f5e9;border-radius:8px;">
                            <strong style="font-size:0.8rem;color:#2e7d32;">🎯 Learning Outcomes:</strong>
                            <p style="font-size:0.8rem;color:#444;margin-top:4px;"><?= $outcomes ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- TOOLS & TECHNOLOGIES -->
<div class="card mb-30">
    <div class="card-header">
        <span class="card-icon">🛠️</span>
        <h3>Tools & Technologies You'll Use</h3>
    </div>
    <div class="card-body">
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <?php
            $tools = [
                '🐍 Python 3.x', '📓 Jupyter Notebook', '🔢 NumPy', '🐼 Pandas',
                '📊 Matplotlib', '🌊 Seaborn', '📈 Plotly', '🤖 Scikit-learn',
                '🌐 Flask', '⚡ Streamlit', '🔤 NLTK', '☁️ Google Colab',
                '📦 Git & GitHub', '🖥️ VS Code',
            ];
            foreach ($tools as $tool): ?>
                <span style="background:#e8eaf6;color:#1a237e;padding:7px 14px;border-radius:20px;font-size:0.82rem;font-weight:600;"><?= $tool ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ENROLL CTA -->
<div style="background:linear-gradient(135deg,#e65100,#ffa726);border-radius:12px;padding:30px;text-align:center;color:white;">
    <h3 style="font-size:1.4rem;font-weight:800;margin-bottom:8px;">Ready to Start Learning?</h3>
    <p style="opacity:0.9;margin-bottom:20px;font-size:0.9rem;">Enroll now and get access to all 12 modules + live Zoom sessions</p>
    <a href="#" class="btn btn-primary btn-lg" onclick="showSection('enrollment');return false;"
       style="background:white;color:#e65100;">
        📝 Enroll Now — ₹4,999
    </a>
</div>
