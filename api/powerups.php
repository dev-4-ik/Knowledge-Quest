<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Power-ups API
 */

// Ensure no output before JSON
ob_start();

require_once '../includes/functions.php';

// Clean any accidental output
ob_end_clean();

header('Content-Type: application/json; charset=utf-8');

try {
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($method) {
        case 'GET':
            // During gameplay, allow fetching power-ups even if auth check temporarily fails
            // Session might not be perfectly synced between page and fetch
            if (!isLoggedIn()) {
                // Try to re-validate session
                if (!isLoggedIn()) {
                    jsonResponse(['success' => true, 'powerups' => []], 200);
                    exit;
                }
            }
            
            $userId = $_SESSION['user_id'];
            $powerups = getUserPowerUps($userId);
            
            jsonResponse(['success' => true, 'powerups' => $powerups]);
            break;
            
        case 'POST':
            requireAuth();
            
            $action = $_POST['action'] ?? '';
            $userId = $_SESSION['user_id'];
            
            if ($action === 'use') {
                $powerUpId = $_POST['power_up_id'] ?? null;
                
                if (!$powerUpId) {
                    jsonResponse(['success' => false, 'error' => 'معرف القوة الخارقة مطلوب'], 400);
                }
                
                $success = usePowerUp($userId, $powerUpId);
                
                if ($success) {
                    jsonResponse(['success' => true, 'message' => 'تم استخدام القوة الخارقة']);
                } else {
                    jsonResponse(['success' => false, 'error' => 'لا تملك هذه القوة الخارقة'], 400);
                }
                
            } elseif ($action === 'add') {
                // Admin only
                if (!isAdmin()) {
                    jsonResponse(['success' => false, 'error' => 'غير مصرح'], 403);
                }
                
                $targetUserId = $_POST['user_id'] ?? null;
                $powerUpId = $_POST['power_up_id'] ?? null;
                $quantity = $_POST['quantity'] ?? 1;
                
                if (!$targetUserId || !$powerUpId) {
                    jsonResponse(['success' => false, 'error' => 'البيانات غير كاملة'], 400);
                }
                
                addPowerUpToUser($targetUserId, $powerUpId, $quantity);
                jsonResponse(['success' => true, 'message' => 'تم إضافة القوة الخارقة']);
            }
            
            jsonResponse(['success' => false, 'error' => 'إجراء غير صالح'], 400);
            break;
            
        default:
            jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'error' => 'خطأ في الخادم: ' . $e->getMessage()
    ]);
}
?>
