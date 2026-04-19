<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Leaderboard Page
 */

require_once '../includes/functions.php';

$leaderboard = getLeaderboard(50);
$currentUserId = $_SESSION['user_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة المتصدرين - رحلة العلم</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .leaderboard-page {
            min-height: calc(100vh - 73px);
            padding: 3rem 0;
        }
        
        .leaderboard-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .leaderboard-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .leaderboard-header p {
            color: var(--text-secondary);
        }
        
        .podium {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 1rem;
            margin-bottom: 3rem;
        }
        
        .podium-item {
            text-align: center;
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            background: var(--bg-card);
            border: 1px solid var(--border);
            transition: all var(--transition);
        }
        
        .podium-item:hover {
            transform: translateY(-5px);
        }
        
        .podium-item.first {
            order: 2;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 184, 0, 0.1));
            border-color: #ffd700;
        }
        
        .podium-item.second {
            order: 1;
            background: linear-gradient(135deg, rgba(192, 192, 192, 0.1), rgba(160, 160, 160, 0.1));
            border-color: #c0c0c0;
        }
        
        .podium-item.third {
            order: 3;
            background: linear-gradient(135deg, rgba(205, 127, 50, 0.1), rgba(184, 115, 51, 0.1));
            border-color: #cd7f32;
        }
        
        .podium-rank {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .podium-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin: 0 auto 0.5rem;
        }
        
        .podium-name {
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .podium-score {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--accent);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-content">
            <a href="../index.php" class="navbar-brand">
                <div class="navbar-brand-icon">🎮</div>
                <span>رحلة العلم</span>
            </a>
            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                <li><a href="user/dashboard.php" class="nav-link">لوحة التحكم</a></li>
                <?php else: ?>
                <li><a href="login.php" class="nav-link">تسجيل الدخول</a></li>
                <?php endif; ?>
                <li><a href="pages/leaderboard.php" class="nav-link active">المتصدرين</a></li>
            </ul>
            <?php if (isLoggedIn()): ?>
            <div class="navbar-user">
                <span style="color: var(--text-secondary);"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <button id="logoutBtn" class="btn btn-sm btn-outline">خروج</button>
            </div>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Leaderboard Page -->
    <div class="leaderboard-page">
        <div class="container">
            <div class="leaderboard-header">
                <h1>🏆 لوحة المتصدرين</h1>
                <p>أفضل اللاعبين في رحلة العلم</p>
            </div>

            <!-- Podium (Top 3) -->
            <?php if (count($leaderboard) >= 3): ?>
            <div class="podium">
                <div class="podium-item second">
                    <div class="podium-rank">🥈</div>
                    <div class="podium-avatar"><?= mb_substr($leaderboard[1]['name'], 0, 1) ?></div>
                    <div class="podium-name"><?= htmlspecialchars($leaderboard[1]['name']) ?></div>
                    <div class="podium-score"><?= $leaderboard[1]['total_score'] ?></div>
                </div>
                <div class="podium-item first">
                    <div class="podium-rank">🥇</div>
                    <div class="podium-avatar"><?= mb_substr($leaderboard[0]['name'], 0, 1) ?></div>
                    <div class="podium-name"><?= htmlspecialchars($leaderboard[0]['name']) ?></div>
                    <div class="podium-score"><?= $leaderboard[0]['total_score'] ?></div>
                </div>
                <div class="podium-item third">
                    <div class="podium-rank">🥉</div>
                    <div class="podium-avatar"><?= mb_substr($leaderboard[2]['name'], 0, 1) ?></div>
                    <div class="podium-name"><?= htmlspecialchars($leaderboard[2]['name']) ?></div>
                    <div class="podium-score"><?= $leaderboard[2]['total_score'] ?></div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Full Leaderboard -->
            <div class="leaderboard-container">
                <div class="leaderboard-list">
                    <?php foreach ($leaderboard as $index => $player): 
                        $rank = $index + 1;
                        $rankClass = $rank === 1 ? 'gold' : ($rank === 2 ? 'silver' : ($rank === 3 ? 'bronze' : 'normal'));
                        $isCurrentUser = $currentUserId && $player['id'] == $currentUserId;
                    ?>
                    <div class="leaderboard-item <?= $isCurrentUser ? 'current-user' : '' ?>">
                        <div class="leaderboard-rank <?= $rankClass ?>">
                            <?= $rank <= 3 ? ($rank === 1 ? '1' : ($rank === 2 ? '2' : '3')) : $rank ?>
                        </div>
                        <div class="leaderboard-avatar">
                            <?= mb_substr($player['name'], 0, 1) ?>
                        </div>
                        <div class="leaderboard-info">
                            <div class="leaderboard-name">
                                <?= htmlspecialchars($player['name']) ?>
                                <?php if ($isCurrentUser): ?>
                                <span style="color: var(--primary); font-size: 0.75rem;">(أنت)</span>
                                <?php endif; ?>
                            </div>
                            <div class="leaderboard-levels">
                                <?= $player['levels_completed'] ?> مستوى مكتمل
                            </div>
                        </div>
                        <div class="leaderboard-score">
                            <?= number_format($player['total_score']) ?> نقطة
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($leaderboard)): ?>
                    <div class="leaderboard-item" style="justify-content: center; padding: 3rem;">
                        <p style="color: var(--text-secondary);">لا يوجد لاعبين بعد. كن الأول! 🎮</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Back Button -->
            <div style="text-align: center; margin-top: 2rem;">
                <?php if (isLoggedIn()): ?>
                <a href="user/dashboard.php" class="btn btn-outline">
                    🔙 العودة للوحة التحكم
                </a>
                <?php else: ?>
                <a href="../index.php" class="btn btn-outline">
                    🔙 العودة للرئيسية
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/game.js"></script>
</body>
</html>
