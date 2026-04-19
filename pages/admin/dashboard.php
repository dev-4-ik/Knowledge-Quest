<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Admin Dashboard
 */

require_once '../../includes/functions.php';

requireAdmin();

// Get statistics
$stats = [
    'users' => fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'user'")['count'],
    'questions' => fetchOne("SELECT COUNT(*) as count FROM questions")['count'],
    'levels' => fetchOne("SELECT COUNT(*) as count FROM levels")['count'],
    'scores' => fetchOne("SELECT COUNT(*) as count FROM scores")['count'],
];

$recentUsers = fetchAll("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5");
$recentScores = fetchAll("SELECT s.*, u.name as user_name, l.name as level_name FROM scores s JOIN users u ON s.user_id = u.id LEFT JOIN levels l ON s.level_id = l.id ORDER BY s.played_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإدارة - رحلة العلم</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-content">
            <a href="../../index.php" class="navbar-brand">
                <div class="navbar-brand-icon">🎮</div>
                <span>رحلة العلم - إدارة</span>
            </a>
            <div class="navbar-user">
                <span style="color: var(--text-secondary);"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <span class="btn btn-sm btn-accent" style="cursor: default;">مدير</span>
                <button id="logoutBtn" class="btn btn-sm btn-outline">خروج</button>
            </div>
        </div>
    </nav>

    <!-- Admin Layout -->
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <ul class="admin-nav">
                <li class="admin-nav-item">
                    <a href="dashboard.php" class="admin-nav-link active">
                        <span class="admin-nav-icon">📊</span>
                        <span>لوحة التحكم</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="questions.php" class="admin-nav-link">
                        <span class="admin-nav-icon">❓</span>
                        <span>الأسئلة</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="levels.php" class="admin-nav-link">
                        <span class="admin-nav-icon">🎯</span>
                        <span>المستويات</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="characters.php" class="admin-nav-link">
                        <span class="admin-nav-icon">👤</span>
                        <span>الشخصيات</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="../leaderboard.php" class="admin-nav-link">
                        <span class="admin-nav-icon">🏆</span>
                        <span>المتصدرين</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Content -->
        <main class="admin-content">
            <div class="admin-header">
                <h1 class="admin-title">📊 لوحة التحكم</h1>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-icon blue">👥</div>
                    <div class="stat-card-value"><?= $stats['users'] ?></div>
                    <div class="stat-card-label">المستخدمين</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon green">❓</div>
                    <div class="stat-card-value"><?= $stats['questions'] ?></div>
                    <div class="stat-card-label">الأسئلة</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon orange">🎯</div>
                    <div class="stat-card-value"><?= $stats['levels'] ?></div>
                    <div class="stat-card-label">المستويات</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon red">🎮</div>
                    <div class="stat-card-value"><?= $stats['scores'] ?></div>
                    <div class="stat-card-label">الألعاب الملعوبة</div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem; margin-top: 2rem;">
                <!-- Recent Users -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">👥 مستخدمون جدد</h3>
                        <a href="users.php" class="btn btn-sm btn-outline">عرض الكل</a>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>البريد</th>
                                <th>تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentUsers as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentUsers)): ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: var(--text-secondary);">لا يوجد مستخدمين</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Recent Scores -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">🎮 آخر النتائج</h3>
                        <a href="../leaderboard.php" class="btn btn-sm btn-outline">عرض الكل</a>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>المستوى</th>
                                <th>النقاط</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentScores as $score): ?>
                            <tr>
                                <td><?= htmlspecialchars($score['user_name']) ?></td>
                                <td><?= htmlspecialchars($score['level_name'] ?? 'عام') ?></td>
                                <td style="color: var(--accent); font-weight: 700;"><?= $score['score'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentScores)): ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: var(--text-secondary);">لا يوجد نتائج</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h3 class="card-title">⚡ إجراءات سريعة</h3>
                </div>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="questions.php?action=add" class="btn btn-primary">
                        ➕ إضافة سؤال
                    </a>
                    <a href="levels.php?action=add" class="btn btn-secondary">
                        ➕ إضافة مستوى
                    </a>
                    <a href="characters.php?action=add" class="btn btn-accent">
                        ➕ إضافة شخصية
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script src="../../assets/js/game.js"></script>
</body>
</html>
