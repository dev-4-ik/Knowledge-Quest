<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Landing Page
 */

require_once 'includes/functions.php';

// Redirect logged in users
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('/knowledge-quest/pages/admin/dashboard.php');
    } else {
        redirect('/knowledge-quest/pages/user/dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رحلة العلم - The Knowledge Quest</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .floating-icons {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        
        .floating-icon {
            position: absolute;
            font-size: 2rem;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-icon:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
        .floating-icon:nth-child(2) { top: 20%; right: 15%; animation-delay: 1s; }
        .floating-icon:nth-child(3) { top: 60%; left: 20%; animation-delay: 2s; }
        .floating-icon:nth-child(4) { top: 40%; right: 10%; animation-delay: 3s; }
        .floating-icon:nth-child(5) { top: 80%; left: 30%; animation-delay: 4s; }
        .floating-icon:nth-child(6) { top: 70%; right: 25%; animation-delay: 5s; }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
            padding: 0 2rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .feature-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 2rem;
            text-align: center;
            border: 1px solid var(--border);
            transition: all var(--transition);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: var(--shadow-glow);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }
        
        .feature-desc {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Floating Background Icons -->
    <div class="floating-icons">
        <span class="floating-icon">📚</span>
        <span class="floating-icon">🎓</span>
        <span class="floating-icon">⭐</span>
        <span class="floating-icon">🏆</span>
        <span class="floating-icon">💡</span>
        <span class="floating-icon">🎯</span>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container navbar-content">
            <a href="index.php" class="navbar-brand">
                <div class="navbar-brand-icon">🎮</div>
                <span>رحلة العلم</span>
            </a>
            <ul class="navbar-nav">
                <li><a href="pages/login.php" class="nav-link">تسجيل الدخول</a></li>
                <li><a href="pages/register.php" class="nav-link active">إنشاء حساب</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">🎮 رحلة العلم</h1>
            <p class="hero-subtitle">
                اختبر معرفتك وانطلق في رحلة تعليمية ممتعة<br>
                حول يوم العلم الجزائري وحياة الشيخ عبد الحميد بن باديس
            </p>
            <div class="hero-buttons">
                <a href="pages/register.php" class="btn btn-primary btn-lg">
                    🚀 ابدأ اللعب الآن
                </a>
                <a href="pages/login.php" class="btn btn-outline btn-lg">
                    🔑 تسجيل الدخول
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3 class="feature-title">أسئلة متنوعة</h3>
                <p class="feature-desc">اختبر معرفتك مع أسئلة متعددة الاختيارات، صح/خطأ، و أكمل الفراغ</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⏱️</div>
                <h3 class="feature-title">تحدي الوقت</h3>
                <p class="feature-desc">أجب بسرعة واحصل على نقاط إضافية للإجابات السريعة</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3 class="feature-title">لوحة المتصدرين</h3>
                <p class="feature-desc">تنافس مع الأصدقاء واستعرض تقدمك على لوحة المتصدرين</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎁</div>
                <h3 class="feature-title">قوى خارقة</h3>
                <p class="feature-desc">استخدم القوى الخارقة لمساعدتك في الإجابة على الأسئلة الصعبة</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⭐</div>
                <h3 class="feature-title">إنجازات</h3>
                <p class="feature-desc">اكسب شارات الإنجازات وأثبت أنك طالب علم حقيقي</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3 class="feature-title">تعلم واستمتع</h3>
                <p class="feature-desc">تعلم عن تاريخ الجزائر وشخصياتها البارزة بطريقة ممتعة</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="text-align: center; padding: 3rem 1rem; border-top: 1px solid var(--border); margin-top: 4rem;">
        <p style="color: var(--text-secondary);">
            🎮 رحلة العلم - The Knowledge Quest &copy; <?= date('Y') ?>
        </p>
        <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.5rem;">
            مخصص ليوم العلم الجزائري
        </p>
    </footer>

    <script src="assets/js/game.js"></script>
</body>
</html>
