<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Admin Levels Management
 */

require_once '../../includes/functions.php';

requireAdmin();

$levels = getAllLevels();

$action = $_GET['action'] ?? 'list';
$editId = $_GET['id'] ?? null;
$editLevel = null;

if ($editId) {
    $editLevel = getLevelById($editId);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستويات - رحلة العلم</title>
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
                    <a href="dashboard.php" class="admin-nav-link">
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
                    <a href="levels.php" class="admin-nav-link active">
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
                <h1 class="admin-title">🎯 إدارة المستويات</h1>
                <button class="btn btn-primary" data-modal="addLevelModal">
                    ➕ إضافة مستوى
                </button>
            </div>

            <?php if ($editLevel): ?>
            <!-- Edit Level Form -->
            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <div style="margin-bottom: 2rem;">
                    <a href="levels.php" style="color: var(--primary); text-decoration: none;">← العودة للقائمة</a>
                </div>
                
                <h2 style="margin-bottom: 2rem;">✏️ تعديل المستوى: <?= htmlspecialchars($editLevel['name']) ?></h2>
                
                <form action="../../api/levels.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editLevel['id'] ?>">
                    
                    <div class="form-group">
                        <label class="form-label">اسم المستوى</label>
                        <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($editLevel['name']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-textarea" rows="4" required><?= htmlspecialchars($editLevel['description']) ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الصعوبة</label>
                        <select name="difficulty" class="form-select" required>
                            <option value="easy" <?= $editLevel['difficulty'] === 'easy' ? 'selected' : '' ?>>سهل</option>
                            <option value="medium" <?= $editLevel['difficulty'] === 'medium' ? 'selected' : '' ?>>متوسط</option>
                            <option value="hard" <?= $editLevel['difficulty'] === 'hard' ? 'selected' : '' ?>>صعب</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الترتيب</label>
                        <input type="number" name="order_num" class="form-input" value="<?= $editLevel['order_num'] ?>" min="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">نقاط الفتح</label>
                        <input type="number" name="unlock_score" class="form-input" value="<?= $editLevel['unlock_score'] ?>" min="0">
                        <small style="color: var(--text-muted); font-size: 0.75rem;">عدد النقاط المطلوبة لفتح هذا المستوى</small>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <a href="levels.php" class="btn btn-outline" style="flex: 1; text-align: center; text-decoration: none;">إلغاء</a>
                        <button type="submit" class="btn btn-primary" style="flex: 1;">حفظ التعديلات</button>
                    </div>
                </form>
            </div>

            <?php else: ?>
            <!-- Levels Grid -->
            <div class="levels-grid">
                <?php foreach ($levels as $level): 
                    $questionCount = fetchOne("SELECT COUNT(*) as count FROM questions WHERE level_id = ?", [$level['id']])['count'];
                ?>
                <div class="level-card">
                    <div class="level-number"><?= $level['order_num'] ?></div>
                    <h3 class="level-name"><?= htmlspecialchars($level['name']) ?></h3>
                    <p class="level-description"><?= htmlspecialchars($level['description']) ?></p>
                    
                    <div class="level-meta">
                        <span class="level-difficulty <?= $level['difficulty'] ?>">
                            <?= $level['difficulty'] === 'easy' ? 'سهل' : ($level['difficulty'] === 'medium' ? 'متوسط' : 'صعب') ?>
                        </span>
                        <span style="color: var(--text-secondary); font-size: 0.875rem;">
                            <?= $questionCount ?> سؤال
                        </span>
                    </div>
                    
                    <p style="color: var(--text-secondary); font-size: 0.875rem; margin-top: 0.5rem;">
                        نقاط الفتح: <?= $level['unlock_score'] ?>
                    </p>
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                        <a href="levels.php?action=edit&id=<?= $level['id'] ?>" class="btn btn-sm btn-outline" style="flex: 1;">تعديل</a>
                        <button class="btn btn-sm btn-danger" onclick="Admin.deleteLevel(<?= $level['id'] ?>)" style="flex: 1;">حذف</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (empty($levels)): ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <p style="color: var(--text-secondary);">لا يوجد مستويات. <a href="#" data-modal="addLevelModal" style="color: var(--primary);">أضف مستوى الآن</a></p>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>

    <!-- Add Level Modal -->
    <div class="modal-overlay" id="addLevelModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">➕ إضافة مستوى جديد</h3>
                <button class="modal-close">&times;</button>
            </div>
            <form action="../../api/levels.php" method="POST">
                <input type="hidden" name="action" value="create">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">اسم المستوى</label>
                        <input type="text" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-textarea" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الصعوبة</label>
                        <select name="difficulty" class="form-select" required>
                            <option value="easy">سهل</option>
                            <option value="medium">متوسط</option>
                            <option value="hard">صعب</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الترتيب</label>
                        <input type="number" name="order_num" class="form-input" value="<?= count($levels) + 1 ?>" min="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">نقاط الفتح</label>
                        <input type="number" name="unlock_score" class="form-input" value="0" min="0">
                        <small style="color: var(--text-muted); font-size: 0.75rem;">عدد النقاط المطلوبة لفتح هذا المستوى</small>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline modal-close-btn">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ المستوى</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../../assets/js/game.js"></script>
</body>
</html>
