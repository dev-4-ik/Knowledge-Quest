<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Admin Characters Management
 */

require_once '../../includes/functions.php';

requireAdmin();

$characters = getAllCharacters();
$levels = getAllLevels();

$action = $_GET['action'] ?? 'list';
$editId = $_GET['id'] ?? null;
$editCharacter = null;

if ($editId) {
    $editCharacter = getCharacterById($editId);
    $editMessages = getCharacterMessages($editId);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الشخصيات - رحلة العلم</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .characters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .character-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            padding: 1.5rem;
            text-align: center;
            transition: all var(--transition);
        }
        
        .character-card:hover {
            border-color: var(--primary);
            transform: translateY(-3px);
        }
        
        .character-avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 1rem;
            overflow: hidden;
            border: 3px solid var(--primary);
        }
        
        .character-avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .character-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }
        
        .character-card p {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
    </style>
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
                    <a href="levels.php" class="admin-nav-link">
                        <span class="admin-nav-icon">🎯</span>
                        <span>المستويات</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="characters.php" class="admin-nav-link active">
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
                <h1 class="admin-title">👤 إدارة الشخصيات</h1>
                <button class="btn btn-primary" data-modal="addCharacterModal">
                    ➕ إضافة شخصية
                </button>
            </div>

            <?php if ($editCharacter): ?>
            <!-- Edit Character Form -->
            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <div style="margin-bottom: 2rem;">
                    <a href="characters.php" style="color: var(--primary); text-decoration: none;">← العودة للقائمة</a>
                </div>
                
                <h2 style="margin-bottom: 2rem;">✏️ تعديل شخصية: <?= htmlspecialchars($editCharacter['name']) ?></h2>
                
                <form action="../../api/characters.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editCharacter['id'] ?>">
                    
                    <div class="form-group">
                        <label class="form-label">اسم الشخصية</label>
                        <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($editCharacter['name']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-textarea" rows="4" required><?= htmlspecialchars($editCharacter['description']) ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الصورة</label>
                        <?php if ($editCharacter['image'] && file_exists('../../' . $editCharacter['image'])): ?>
                        <div style="margin-bottom: 1rem;">
                            <img src="../../<?= $editCharacter['image'] ?>" style="max-width: 150px; border-radius: var(--radius-md); border: 2px solid var(--primary);">
                            <p style="color: var(--text-secondary); font-size: 0.875rem; margin-top: 0.5rem;">الصورة الحالية</p>
                        </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-input" accept="image/*">
                        <p style="color: var(--text-secondary); font-size: 0.875rem; margin-top: 0.5rem;">اختياري: اترك فارغاً للاحتفاظ بالصورة الحالية</p>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <a href="characters.php" class="btn btn-outline" style="flex: 1; text-align: center; text-decoration: none;">إلغاء</a>
                        <button type="submit" class="btn btn-primary" style="flex: 1;">حفظ التغييرات</button>
                    </div>
                </form>
            </div>

            <?php else: ?>
            <!-- Characters Grid -->
            <div class="characters-grid">
                <?php foreach ($characters as $character): 
                    $messageCount = fetchOne("SELECT COUNT(*) as count FROM character_messages WHERE character_id = ?", [$character['id']])['count'];
                ?>
                <div class="character-card">
                    <div class="character-avatar-large">
                        <?php if ($character['image'] && file_exists('../../' . $character['image'])): ?>
                        <img src="../../<?= $character['image'] ?>" alt="<?= htmlspecialchars($character['name']) ?>">
                        <?php else: ?>
                        <span>👤</span>
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($character['name']) ?></h3>
                    <p><?= mb_substr(htmlspecialchars($character['description']), 0, 100) ?>...</p>
                    <p style="color: var(--text-muted);"><?= $messageCount ?> رسائل</p>
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                        <a href="characters.php?action=edit&id=<?= $character['id'] ?>" class="btn btn-sm btn-outline" style="flex: 1;">تعديل</a>
                        <button class="btn btn-sm btn-danger" onclick="Admin.deleteCharacter(<?= $character['id'] ?>)" style="flex: 1;">حذف</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (empty($characters)): ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <p style="color: var(--text-secondary);">لا يوجد شخصيات. <a href="#" data-modal="addCharacterModal" style="color: var(--primary);">أضف شخصية الآن</a></p>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>

    <!-- Add Character Modal -->
    <div class="modal-overlay" id="addCharacterModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">➕ إضافة شخصية جديدة</h3>
                <button class="modal-close">&times;</button>
            </div>
            <form action="../../api/characters.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="create">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">اسم الشخصية</label>
                        <input type="text" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-textarea" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الصورة</label>
                        <input type="file" name="image" class="form-input" accept="image/*">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">رسالة الترحيب</label>
                        <textarea name="welcome_message" class="form-textarea" rows="2" placeholder="رسالة تظهر عند بداية اللعب..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">المستوى المرتبط (اختياري)</label>
                        <select name="level_id" class="form-select">
                            <option value="">جميع المستويات</option>
                            <?php foreach ($levels as $level): ?>
                            <option value="<?= $level['id'] ?>"><?= htmlspecialchars($level['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline modal-close-btn">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ الشخصية</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../../assets/js/game.js"></script>
</body>
</html>
