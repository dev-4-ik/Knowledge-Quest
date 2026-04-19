<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Admin Questions Management
 */

require_once '../../includes/functions.php';

requireAdmin();

$levels = getAllLevels();
$questions = fetchAll(
    "SELECT q.*, l.name as level_name FROM questions q JOIN levels l ON q.level_id = l.id ORDER BY q.id DESC"
);

$action = $_GET['action'] ?? 'list';
$editId = $_GET['id'] ?? null;
$editQuestion = null;

if ($editId) {
    $editQuestion = getQuestionWithAnswers($editId);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الأسئلة - رحلة العلم</title>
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
                    <a href="questions.php" class="admin-nav-link active">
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
                <h1 class="admin-title">❓ إدارة الأسئلة</h1>
                <button class="btn btn-primary" data-modal="addQuestionModal">
                    ➕ إضافة سؤال
                </button>
            </div>

            <?php if ($editQuestion): ?>
            <!-- Edit Question Form -->
            <div class="card" style="max-width: 900px; margin: 0 auto;">
                <div style="margin-bottom: 2rem;">
                    <a href="questions.php" style="color: var(--primary); text-decoration: none;">← العودة للقائمة</a>
                </div>
                
                <h2 style="margin-bottom: 2rem;">✏️ تعديل السؤال</h2>
                
                <form action="../../api/questions.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editQuestion['id'] ?>">
                    
                    <div class="form-group">
                        <label class="form-label">نص السؤال</label>
                        <textarea name="question_text" class="form-textarea" required><?= htmlspecialchars($editQuestion['question_text']) ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">نوع السؤال</label>
                        <select name="type" class="form-select" required>
                            <option value="mcq" <?= $editQuestion['type'] === 'mcq' ? 'selected' : '' ?>>متعدد الاختيارات</option>
                            <option value="true_false" <?= $editQuestion['type'] === 'true_false' ? 'selected' : '' ?>>صح/خطأ</option>
                            <option value="fill_blank" <?= $editQuestion['type'] === 'fill_blank' ? 'selected' : '' ?>>اكمل الفراغ</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">المستوى</label>
                        <select name="level_id" class="form-select" required>
                            <?php foreach ($levels as $level): ?>
                            <option value="<?= $level['id'] ?>" <?= $editQuestion['level_id'] == $level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">التلميح (اختياري)</label>
                        <input type="text" name="hint" class="form-input" placeholder="تلميح للمساعدة في الإجابة" value="<?= htmlspecialchars($editQuestion['hint'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الوقت المحدد (ثواني)</label>
                        <input type="number" name="time_limit" class="form-input" value="<?= $editQuestion['time_limit'] ?>" min="5" max="60">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">النقاط</label>
                        <input type="number" name="points" class="form-input" value="<?= $editQuestion['points'] ?>" min="5" max="100">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الإجابات</label>
                        <div id="editAnswersContainer">
                            <?php if ($editQuestion['answers']): ?>
                                <?php foreach ($editQuestion['answers'] as $index => $answer): ?>
                                <div class="form-group">
                                    <div class="flex gap-md items-center">
                                        <input type="text" name="answers[]" class="form-input" placeholder="الإجابة <?= $index + 1 ?>" value="<?= htmlspecialchars($answer['answer_text']) ?>" required>
                                        <label class="flex items-center gap-sm" style="white-space: nowrap;">
                                            <input type="radio" name="correct_answer" value="<?= $index ?>" <?= $answer['is_correct'] ? 'checked' : '' ?>>
                                            <span>صحيحة</span>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <a href="questions.php" class="btn btn-outline" style="flex: 1; text-align: center; text-decoration: none;">إلغاء</a>
                        <button type="submit" class="btn btn-primary" style="flex: 1;">حفظ التعديلات</button>
                    </div>
                </form>
            </div>

            <?php else: ?>
            <!-- Questions Table -->
            <div class="card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>السؤال</th>
                            <th>النوع</th>
                            <th>المستوى</th>
                            <th>النقاط</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($questions as $index => $question): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= mb_substr(htmlspecialchars($question['question_text']), 0, 50) ?>...</td>
                            <td>
                                <?php if ($question['type'] === 'mcq'): ?>
                                <span style="color: var(--primary);">متعدد الاختيارات</span>
                                <?php elseif ($question['type'] === 'true_false'): ?>
                                <span style="color: var(--secondary);">صح/خطأ</span>
                                <?php else: ?>
                                <span style="color: var(--accent);">اكمل الفراغ</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($question['level_name']) ?></td>
                            <td><?= $question['points'] ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="questions.php?action=edit&id=<?= $question['id'] ?>" class="table-btn edit">تعديل</a>
                                    <button class="table-btn delete" onclick="Admin.deleteQuestion(<?= $question['id'] ?>)">حذف</button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($questions)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                                لا يوجد أسئلة. <a href="#" data-modal="addQuestionModal" style="color: var(--primary);">أضف سؤالاً الآن</a>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Add Question Modal -->
    <div class="modal-overlay" id="addQuestionModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">➕ إضافة سؤال جديد</h3>
                <button class="modal-close">&times;</button>
            </div>
            <form action="../../api/questions.php" method="POST">
                <input type="hidden" name="action" value="create">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">نص السؤال</label>
                        <textarea name="question_text" class="form-textarea" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">نوع السؤال</label>
                        <select name="type" id="questionType" class="form-select" onchange="Admin.updateQuestionType()" required>
                            <option value="mcq">متعدد الاختيارات</option>
                            <option value="true_false">صح/خطأ</option>
                            <option value="fill_blank">اكمل الفراغ</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">المستوى</label>
                        <select name="level_id" class="form-select" required>
                            <?php foreach ($levels as $level): ?>
                            <option value="<?= $level['id'] ?>"><?= htmlspecialchars($level['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">التلميح (اختياري)</label>
                        <input type="text" name="hint" class="form-input" placeholder="تلميح للمساعدة في الإجابة">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الوقت المحدد (ثواني)</label>
                        <input type="number" name="time_limit" class="form-input" value="15" min="5" max="60">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">النقاط</label>
                        <input type="number" name="points" class="form-input" value="10" min="5" max="100">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الإجابات</label>
                        <div id="answersContainer">
                            <div class="form-group">
                                <div class="flex gap-md items-center">
                                    <input type="text" name="answers[]" class="form-input" placeholder="الإجابة 1" required>
                                    <label class="flex items-center gap-sm" style="white-space: nowrap;">
                                        <input type="radio" name="correct_answer" value="0" checked>
                                        <span>صحيحة</span>
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="flex gap-md items-center">
                                    <input type="text" name="answers[]" class="form-input" placeholder="الإجابة 2" required>
                                    <label class="flex items-center gap-sm" style="white-space: nowrap;">
                                        <input type="radio" name="correct_answer" value="1">
                                        <span>صحيحة</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="addAnswerBtn" class="btn btn-sm btn-outline" onclick="Admin.addAnswerField()" style="margin-top: 0.5rem;">
                            ➕ إضافة إجابة
                        </button>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline modal-close-btn">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ السؤال</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../../assets/js/game.js"></script>
</body>
</html>
