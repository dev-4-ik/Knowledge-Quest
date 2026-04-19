<?php
/**
 * رحلة العلم - The Knowledge Quest
 * User Dashboard
 */

require_once '../../includes/functions.php';

requireAuth();

$user = getCurrentUser();
$levels = getAllLevels();
$userProgress = getUserProgress($_SESSION['user_id']);
$totalScore = getUserTotalScore($_SESSION['user_id']);
$achievements = getUserAchievements($_SESSION['user_id']);

// Create progress map
$progressMap = [];
foreach ($userProgress as $progress) {
    $progressMap[$progress['level_id']] = $progress;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - رحلة العلم</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .dashboard-header {
            background: var(--gradient-dark);
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border);
        }
        
        .user-welcome {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .user-avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            border: 3px solid var(--primary);
            box-shadow: var(--shadow-glow);
        }
        
        .user-info h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .user-info p {
            color: var(--text-secondary);
        }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .stat-box {
            background: var(--bg-card);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            border: 1px solid var(--border);
        }
        
        .stat-box-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent);
        }
        
        .stat-box-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .achievements-preview {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        
        .achievement-badge {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: var(--shadow-glow-orange);
            animation: float 3s ease-in-out infinite;
        }
        
        .achievement-badge:nth-child(2) { animation-delay: 0.5s; }
        .achievement-badge:nth-child(3) { animation-delay: 1s; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-content">
            <a href="../../index.php" class="navbar-brand">
                <div class="navbar-brand-icon">🎮</div>
                <span>رحلة العلم</span>
            </a>
            <ul class="navbar-nav">
                <li><a href="dashboard.php" class="nav-link active">لوحة التحكم</a></li>
                <li><a href="leaderboard.php" class="nav-link">المتصدرين</a></li>
                <li><a href="achievements.php" class="nav-link">الإنجازات</a></li>
            </ul>
            <div class="navbar-user">
                <span style="color: var(--text-secondary);"><?= htmlspecialchars($user['name']) ?></span>
                <div class="user-avatar">
                    <?= mb_substr($user['name'], 0, 1) ?>
                </div>
                <button id="logoutBtn" class="btn btn-sm btn-outline">خروج</button>
            </div>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="user-welcome">
                <div class="user-avatar-large">
                    <?= mb_substr($user['name'], 0, 1) ?>
                </div>
                <div class="user-info">
                    <h1>أهلاً، <?= htmlspecialchars($user['name']) ?>! 👋</h1>
                    <p>مستعد لمواصلة رحلة العلم اليوم؟</p>
                </div>
            </div>
            
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-box-value"><?= $totalScore ?></div>
                    <div class="stat-box-label">النقاط الكلية</div>
                </div>
                <div class="stat-box">
                    <div class="stat-box-value"><?= count(array_filter($userProgress, fn($p) => $p['is_completed'])) ?></div>
                    <div class="stat-box-label">المستويات المكتملة</div>
                </div>
                <div class="stat-box">
                    <div class="stat-box-value"><?= count($achievements) ?></div>
                    <div class="stat-box-label">الإنجازات</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Achievements Preview -->
        <?php if (!empty($achievements)): ?>
        <section style="margin-bottom: 3rem;">
            <h2 class="section-title">🏆 إنجازاتك</h2>
            <div class="achievements-preview">
                <?php foreach (array_slice($achievements, 0, 5) as $achievement): ?>
                <div class="achievement-badge" title="<?= htmlspecialchars($achievement['name']) ?>">
                    <?= $achievement['icon'] ? '🏅' : '⭐' ?>
                </div>
                <?php endforeach; ?>
                <?php if (count($achievements) > 5): ?>
                <a href="achievements.php" class="btn btn-outline" style="border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    +<?= count($achievements) - 5 ?>
                </a>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Levels Section -->
        <section>
            <h2 class="section-title">🎯 اختر مستواك</h2>
            
            <div class="levels-grid">
                <?php foreach ($levels as $level): 
                    $progress = $progressMap[$level['id']] ?? null;
                    $isLocked = !$progress || !$progress['is_unlocked'];
                    $isCompleted = $progress && $progress['is_completed'];
                ?>
                <div class="level-card <?= $isLocked ? 'locked' : '' ?> <?= $isCompleted ? 'completed' : '' ?>">
                    <div class="level-number">
                        <?= $isCompleted ? '✓' : $level['order_num'] ?>
                    </div>
                    <h3 class="level-name"><?= htmlspecialchars($level['name']) ?></h3>
                    <p class="level-description"><?= htmlspecialchars($level['description']) ?></p>
                    
                    <div class="level-meta">
                        <span class="level-difficulty <?= $level['difficulty'] ?>">
                            <?= $level['difficulty'] === 'easy' ? 'سهل' : ($level['difficulty'] === 'medium' ? 'متوسط' : 'صعب') ?>
                        </span>
                    </div>
                    
                    <?php if ($isCompleted): ?>
                    <p class="level-score">أفضل نتيجة: <?= $progress['best_score'] ?> نقطة</p>
                    <?php endif; ?>
                    
                    <?php if (!$isLocked): ?>
                    <a href="game.php?level=<?= $level['id'] ?>" class="btn btn-primary w-full" style="margin-top: 1rem;">
                        <?= $isCompleted ? 'إعادة اللعب' : 'ابدأ اللعب' ?> 🎮
                    </a>
                    <?php else: ?>
                    <button class="btn btn-outline w-full" style="margin-top: 1rem;" disabled>
                        🔒 مقفل
                    </button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Quick Actions -->
        <section style="margin-top: 3rem; margin-bottom: 3rem;">
            <h2 class="section-title">⚡ إجراءات سريعة</h2>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="../leaderboard.php" class="btn btn-secondary">
                    🏆 عرض المتصدرين
                </a>
                <a href="achievements.php" class="btn btn-accent">
                    ⭐ إنجازاتي
                </a>
            </div>
        </section>
    </div>

    <script src="../../assets/js/game.js"></script>
</body>
</html>
