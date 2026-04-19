<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Levels API
 */

require_once '../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $levelId = $_GET['id'] ?? null;
        
        if ($levelId) {
            $level = getLevelById($levelId);
            if ($level) {
                jsonResponse(['success' => true, 'level' => $level]);
            } else {
                jsonResponse(['success' => false, 'error' => 'المستوى غير موجود'], 404);
            }
        } else {
            $levels = getAllLevels();
            jsonResponse(['success' => true, 'levels' => $levels]);
        }
        break;
        
    case 'POST':
        requireAdmin();
        
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $difficulty = $_POST['difficulty'] ?? 'easy';
            $orderNum = $_POST['order_num'] ?? 0;
            $unlockScore = $_POST['unlock_score'] ?? 0;
            
            if (empty($name)) {
                jsonResponse(['success' => false, 'error' => 'اسم المستوى مطلوب'], 400);
            }
            
            $levelId = createLevel($name, $description, $difficulty, $orderNum, $unlockScore);
            
            // Initialize progress for all users
            $users = fetchAll("SELECT id FROM users WHERE role = 'user'");
            foreach ($users as $user) {
                // Check if first level
                if ($orderNum == 1) {
                    executeQuery(
                        "INSERT INTO user_progress (user_id, level_id, is_unlocked) VALUES (?, ?, 1)",
                        [$user['id'], $levelId]
                    );
                } else {
                    executeQuery(
                        "INSERT INTO user_progress (user_id, level_id, is_unlocked) VALUES (?, ?, 0)",
                        [$user['id'], $levelId]
                    );
                }
            }
            
            jsonResponse(['success' => true, 'level_id' => $levelId, 'message' => 'تم إضافة المستوى بنجاح']);
            
        } elseif ($action === 'update') {
            $levelId = $_POST['id'] ?? null;
            
            if (!$levelId) {
                jsonResponse(['success' => false, 'error' => 'معرف المستوى مطلوب'], 400);
            }
            
            $data = [
                'name' => $_POST['name'] ?? null,
                'description' => $_POST['description'] ?? null,
                'difficulty' => $_POST['difficulty'] ?? null,
                'order_num' => $_POST['order_num'] ?? null,
                'unlock_score' => $_POST['unlock_score'] ?? null
            ];
            
            $data = array_filter($data, fn($v) => $v !== null);
            
            updateLevel($levelId, $data);
            jsonResponse(['success' => true, 'message' => 'تم تحديث المستوى بنجاح']);
        }
        
        jsonResponse(['success' => false, 'error' => 'إجراء غير صالح'], 400);
        break;
        
    case 'DELETE':
        requireAdmin();
        
        parse_str(file_get_contents('php://input'), $data);
        $levelId = $data['id'] ?? null;
        
        if (!$levelId) {
            jsonResponse(['success' => false, 'error' => 'معرف المستوى مطلوب'], 400);
        }
        
        deleteLevel($levelId);
        jsonResponse(['success' => true, 'message' => 'تم حذف المستوى بنجاح']);
        break;
        
    default:
        jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
}
