<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Authentication Handler
 */

// Ensure no output before JSON
ob_start();

error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once 'functions.php';

// Clean any accidental output
ob_end_clean();

// Handle login
function handleLogin($email, $password) {
    $user = getUserByEmail($email);
    
    if (!$user) {
        return ['success' => false, 'error' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'];
    }
    
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'error' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'];
    }
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_photo'] = $user['photo_profile'];
    
    return [
        'success' => true,
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'photo' => $user['photo_profile']
        ],
        'redirect' => $user['role'] === 'admin' ? '/knowledge-quest/pages/admin/dashboard.php' : '/knowledge-quest/pages/user/dashboard.php'
    ];
}

// Handle register
function handleRegister($name, $email, $password, $confirmPassword) {
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'error' => 'جميع الحقول مطلوبة'];
    }
    
    if ($password !== $confirmPassword) {
        return ['success' => false, 'error' => 'كلمتا المرور غير متطابقتين'];
    }
    
    if (strlen($password) < 6) {
        return ['success' => false, 'error' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'البريد الإلكتروني غير صالح'];
    }
    
    // Check if email exists
    if (getUserByEmail($email)) {
        return ['success' => false, 'error' => 'البريد الإلكتروني مستخدم بالفعل'];
    }
    
    // Create user
    $userId = createUser($name, $email, $password);
    
    if ($userId) {
        // Auto login after registration
        return handleLogin($email, $password);
    }
    
    return ['success' => false, 'error' => 'فشل إنشاء الحساب'];
}

// Handle logout
function handleLogout() {
    // Clear session
    $_SESSION = [];
    
    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
    
    return ['success' => true, 'redirect' => '/knowledge-quest/index.php'];
}

// Handle password change
function handleChangePassword($userId, $currentPassword, $newPassword, $confirmPassword) {
    $user = getUserById($userId);
    
    if (!password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'error' => 'كلمة المرور الحالية غير صحيحة'];
    }
    
    if ($newPassword !== $confirmPassword) {
        return ['success' => false, 'error' => 'كلمتا المرور الجديدة غير متطابقتين'];
    }
    
    if (strlen($newPassword) < 6) {
        return ['success' => false, 'error' => 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل'];
    }
    
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    executeQuery("UPDATE users SET password = ? WHERE id = ?", [$hashedPassword, $userId]);
    
    return ['success' => true, 'message' => 'تم تغيير كلمة المرور بنجاح'];
}

// API endpoint handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'login':
                $email = sanitizeInput($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                jsonResponse(handleLogin($email, $password));
                break;
                
            case 'register':
                $name = sanitizeInput($_POST['name'] ?? '');
                $email = sanitizeInput($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
                jsonResponse(handleRegister($name, $email, $password, $confirmPassword));
                break;
                
            case 'logout':
                jsonResponse(handleLogout());
                break;
                
            case 'change_password':
                requireAuth();
                $currentPassword = $_POST['current_password'] ?? '';
                $newPassword = $_POST['new_password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
                jsonResponse(handleChangePassword($_SESSION['user_id'], $currentPassword, $newPassword, $confirmPassword));
                break;
                
            default:
                jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
        }
    } catch (Exception $e) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'خطأ في الخادم: ' . $e->getMessage()]);
        exit;
    }
} else {
    jsonResponse(['success' => false, 'error' => 'Only POST requests allowed'], 405);
}
?>
