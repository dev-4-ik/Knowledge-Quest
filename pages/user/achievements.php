<?php
/**
 * رحلة العلم - The Knowledge Quest
 * User Achievements Page
 */

require_once '../../includes/functions.php';

requireAuth();

$allAchievements = getAllAchievements();
$userAchievements = getUserAchievements($_SESSION['user_id']);
$earnedAchievementIds = array_column($userAchievements, 'achievement_id');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنجازاتي - رحلة العلم</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .achievements-page {
            min-height: calc(100vh - 73px);
            padding: 3rem 0;
        }
        
        .achievements-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .achievements-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .achievements-header p {
            color: var(--text-secondary);
        }
        
        .progress-summary {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
            border: 1px solid var(--border);
        }
        
        .progress-ring {
            width: 150px;
            height: 150px;
            margin: 0 auto 1rem;
            position: relative;
        }
        
        .progress-ring svg {
            transform: rotate(-90deg);
        }
        
        .progress-ring-circle {
            fill: none;
            stroke: var(--border);
            stroke-width: 10;
        }
        
        .progress-ring-progress {
            fill: none;
            stroke: url(#gradient);
            stroke-width: 10;
            stroke-linecap: round;
            transition: stroke-dashoffset 1s ease;
        }
        
        .progress-ring-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2rem;
            font-weight: 800;
        }
        
        .achievements-grid-custom {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .achievement-card-custom {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all var(--transition);
        }
        
        .achievement-card-custom.earned {
            border-color: var(--accent);
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(249, 115, 22, 0.05));
        }
        
        .achievement-card-custom:not(.earned) {
            opacity: 0.6;
        }
        
        .achievement-card-custom:hover {
            transform: translateY(-3px);
        }
        
        .achievement-icon-custom {
            width: 60px;
            height: 60px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            flex-shrink: 0;
        }
        
        .achievement-card-custom.earned .achievement-icon-custom {
            background: var(--gradient-accent);
        }
        
        .achievement-card-custom:not(.earned) .achievement-icon-custom {
            background: var(--bg-darker);
            filter: grayscale(1);
        }
        
        .achievement-info-custom {
            flex: 1;
        }
        
        .achievement-name-custom {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }
        
        .achievement-desc-custom {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }
        
        .achievement-status {
            font-size: 1.5rem;
        }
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
                <li><a href="dashboard.php" class="nav-link">لوحة التحكم</a></li>
                <li><a href="../leaderboard.php" class="nav-link">المتصدرين</a></li>
                <li><a href="achievements.php" class="nav-link active">الإنجازات</a></li>
            </ul>
            <div class="navbar-user">
                <span style="color: var(--text-secondary);"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <button id="logoutBtn" class="btn btn-sm btn-outline">خروج</button>
            </div>
        </div>
    </nav>

    <!-- Achievements Page -->
    <div class="achievements-page">
        <div class="container">
            <div class="achievements-header">
                <h1>🏆 إنجازاتي</h1>
                <p>اكسب المزيد من الإنجازات وأثبت مهاراتك</p>
            </div>

            <!-- Progress Summary -->
            <div class="progress-summary">
                <div class="progress-ring">
                    <svg width="150" height="150">
                        <defs>
                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:#f59e0b"/>
                                <stop offset="100%" style="stop-color:#f97316"/>
                            </linearGradient>
                        </defs>
                        <circle class="progress-ring-circle" cx="75" cy="75" r="65"></circle>
                        <circle class="progress-ring-progress" cx="75" cy="75" r="65"
                                stroke-dasharray="408.4"
                                stroke-dashoffset="<?= 408.4 - (408.4 * count($userAchievements) / max(count($allAchievements), 1)) ?>"></circle>
                    </svg>
                    <div class="progress-ring-text">
                        <?= count($userAchievements) ?>/<?= count($allAchievements) ?>
                    </div>
                </div>
                <p style="color: var(--text-secondary);">
                    لقد أكملت <?= count($userAchievements) ?> من <?= count($allAchievements) ?> إنجاز
                </p>
            </div>

            <!-- Achievements Grid -->
            <div class="achievements-grid-custom">
                <?php foreach ($allAchievements as $achievement): 
                    $isEarned = in_array($achievement['id'], $earnedAchievementIds);
                ?>
                <div class="achievement-card-custom <?= $isEarned ? 'earned' : '' ?>">
                    <div class="achievement-icon-custom">
                        <?= $achievement['icon'] ?? '🏅' ?>
                    </div>
                    <div class="achievement-info-custom">
                        <div class="achievement-name-custom"><?= htmlspecialchars($achievement['name']) ?></div>
                        <div class="achievement-desc-custom"><?= htmlspecialchars($achievement['description']) ?></div>
                    </div>
                    <div class="achievement-status">
                        <?= $isEarned ? '✅' : '🔒' ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Back Button -->
            <div style="text-align: center; margin-top: 3rem;">
                <a href="dashboard.php" class="btn btn-outline">
                    🔙 العودة للوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <script src="../../assets/js/game.js"></script>
</body>
</html>
