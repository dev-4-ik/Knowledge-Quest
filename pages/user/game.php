<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Game Page
 */

require_once '../../includes/functions.php';

requireAuth();

$levelId = $_GET['level'] ?? null;

if (!$levelId) {
    redirect('dashboard.php');
}

// Check if level is unlocked
if (!isLevelUnlocked($_SESSION['user_id'], $levelId)) {
    showAlert('هذا المستوى مقفل! أكمل المستويات السابقة أولاً.', 'warning');
    redirect('dashboard.php');
}

$level = getLevelById($levelId);
$characters = getAllCharacters();
$character = $characters[array_rand($characters)]; // Random character for this level
$messages = getCharacterMessages($character['id'], $levelId);
$welcomeMessage = $messages[0]['message'] ?? 'مرحباً! هل أنت مستعد للتحدي؟';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اللعب - <?= htmlspecialchars($level['name']) ?> - رحلة العلم</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .game-page {
            min-height: calc(100vh - 73px);
            padding: 2rem 0;
        }
        
        .character-intro {
            animation: fadeIn 0.8s ease;
        }
        
        .start-game-btn {
            margin-top: 2rem;
            animation: pulse 2s infinite;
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
            </ul>
            <div class="navbar-user">
                <span style="color: var(--text-secondary);"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <button id="logoutBtn" class="btn btn-sm btn-outline">خروج</button>
            </div>
        </div>
    </nav>

    <!-- Game Page -->
    <div class="game-page">
        <div class="container">
            <!-- Level Info -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <span class="question-number"><?= htmlspecialchars($level['name']) ?></span>
                <p style="color: var(--text-secondary); margin-top: 0.5rem;">
                    الصعوبة: 
                    <span class="level-difficulty <?= $level['difficulty'] ?>" style="display: inline-flex;">
                        <?= $level['difficulty'] === 'easy' ? 'سهل' : ($level['difficulty'] === 'medium' ? 'متوسط' : 'صعب') ?>
                    </span>
                </p>
            </div>

            <!-- Character Introduction -->
            <div id="characterIntro" class="character-intro">
                <div class="character-dialog">
                    <div class="character-avatar">
                        <?php if ($character['image'] && file_exists('../../' . $character['image'])): ?>
                        <img src="../../<?= $character['image'] ?>" alt="<?= htmlspecialchars($character['name']) ?>">
                        <?php else: ?>
                        <span>👤</span>
                        <?php endif; ?>
                    </div>
                    <div class="character-info">
                        <h3 class="character-name"><?= htmlspecialchars($character['name']) ?></h3>
                        <p class="character-message"><?= htmlspecialchars($welcomeMessage) ?></p>
                    </div>
                </div>
                
                <div style="text-align: center;">
                    <button class="btn btn-primary btn-lg start-game-btn" onclick="Game.startLevel(<?= $levelId ?>)">
                        🚀 ابدأ اللعب
                    </button>
                </div>
            </div>

            <!-- Game Container -->
            <div id="gameContainer" class="game-container hidden"></div>
        </div>
    </div>

    <script src="../../assets/js/game.js"></script>
</body>
</html>
