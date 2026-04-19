<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Installation Script
 */

// Check if already installed
if (file_exists(__DIR__ . '/.installed')) {
    die('التطبيق مثبت بالفعل. لإعادة التثبيت، احذف ملف .installed');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbName = $_POST['db_name'] ?? 'knowledge_quest';
    $dbUser = $_POST['db_user'] ?? 'root';
    $dbPass = $_POST['db_pass'] ?? '';
    $adminEmail = $_POST['admin_email'] ?? 'admin@knowledgequest.com';
    $adminPassword = $_POST['admin_password'] ?? '';
    
    try {
        // Test connection
        $pdo = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE $dbName");
        
        // Read and execute SQL file
        $sql = file_get_contents(__DIR__ . '/database.sql');
        
        // Remove CREATE DATABASE statement since we already created it
        $sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
        $sql = preg_replace('/USE \w+;/i', '', $sql);
        
        // Execute SQL
        $pdo->exec($sql);
        
        // Update admin password if provided
        if (!empty($adminPassword)) {
            $hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET email = ?, password = ? WHERE role = 'admin'")
                ->execute([$adminEmail, $hashedPassword]);
        } else {
            $pdo->prepare("UPDATE users SET email = ? WHERE role = 'admin'")
                ->execute([$adminEmail]);
        }
        
        // Update db.php with new credentials
        $dbFile = __DIR__ . '/includes/db.php';
        $dbContent = file_get_contents($dbFile);
        $dbContent = preg_replace("/define\('DB_HOST', '.*?'\)/", "define('DB_HOST', '$dbHost')", $dbContent);
        $dbContent = preg_replace("/define\('DB_NAME', '.*?'\)/", "define('DB_NAME', '$dbName')", $dbContent);
        $dbContent = preg_replace("/define\('DB_USER', '.*?'\)/", "define('DB_USER', '$dbUser')", $dbContent);
        $dbContent = preg_replace("/define\('DB_PASS', '.*?'\)/", "define('DB_PASS', '$dbPass')", $dbContent);
        file_put_contents($dbFile, $dbContent);
        
        // Create .installed file
        file_put_contents(__DIR__ . '/.installed', date('Y-m-d H:i:s'));
        
        $success = 'تم التثبيت بنجاح! <a href="index.php">اذهب إلى الصفحة الرئيسية</a>';
        
    } catch (PDOException $e) {
        $error = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
    } catch (Exception $e) {
        $error = 'خطأ: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تثبيت رحلة العلم</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: #f8fafc;
        }
        
        .install-card {
            background: #1e293b;
            border-radius: 1rem;
            border: 1px solid #334155;
            padding: 2.5rem;
            width: 100%;
            max-width: 500px;
        }
        
        .install-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .install-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1rem;
        }
        
        .install-title {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #94a3b8;
            font-size: 0.875rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #0f172a;
            border: 2px solid #334155;
            border-radius: 0.5rem;
            color: #f8fafc;
            font-size: 1rem;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #6366f1;
        }
        
        .btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 0.5rem;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid #ef4444;
            color: #ef4444;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid #10b981;
            color: #10b981;
        }
        
        .alert-success a {
            color: #10b981;
            text-decoration: underline;
        }
        
        .section-title {
            font-size: 1rem;
            color: #6366f1;
            margin: 1.5rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #334155;
        }
    </style>
</head>
<body>
    <div class="install-card">
        <div class="install-header">
            <div class="install-icon">🎮</div>
            <h1 class="install-title">تثبيت رحلة العلم</h1>
            <p style="color: #94a3b8;">أكمل الإعدادات للبدء</p>
        </div>
        
        <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
        <?php else: ?>
        
        <form method="POST">
            <div class="section-title">🔌 إعدادات قاعدة البيانات</div>
            
            <div class="form-group">
                <label class="form-label">خادم قاعدة البيانات</label>
                <input type="text" name="db_host" class="form-input" value="localhost" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">اسم قاعدة البيانات</label>
                <input type="text" name="db_name" class="form-input" value="knowledge_quest" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">اسم المستخدم</label>
                <input type="text" name="db_user" class="form-input" value="root" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">كلمة المرور</label>
                <input type="password" name="db_pass" class="form-input">
            </div>
            
            <div class="section-title">👤 حساب المدير</div>
            
            <div class="form-group">
                <label class="form-label">البريد الإلكتروني للمدير</label>
                <input type="email" name="admin_email" class="form-input" value="admin@knowledgequest.com" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">كلمة مرور المدير (اختياري)</label>
                <input type="password" name="admin_password" class="form-input" placeholder="اترك فارغاً للاحتفاظ بـ admin123">
            </div>
            
            <button type="submit" class="btn">🚀 بدء التثبيت</button>
        </form>
        
        <?php endif; ?>
    </div>
</body>
</html>
