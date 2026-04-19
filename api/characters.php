<?php
/*including the functions*/
require_once '../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $characterId = $_GET['id'] ?? null;
        
        if ($characterId) {
            $character = getCharacterById($characterId);
            if ($character) {
                $character['messages'] = getCharacterMessages($characterId);
                jsonResponse(['success' => true, 'character' => $character]);
            } else {
                jsonResponse(['success' => false, 'error' => 'الشخصية غير موجودة'], 404);
            }
        } else {
            $characters = getAllCharacters();
            jsonResponse(['success' => true, 'characters' => $characters]);
        }
        break;
        
    case 'POST':
        requireAdmin();
        
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $image = null;
            
            if (empty($name)) {
                jsonResponse(['success' => false, 'error' => 'اسم الشخصية مطلوب'], 400);
            }
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
                $uploadDir = dirname(__DIR__) . '/assets/images/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $result = uploadFile($_FILES['image'], $uploadDir);
                if ($result['success']) {
                    $image = 'assets/images/' . $result['filename'];
                }
            }
            
            $characterId = createCharacter($name, $image, $description);
            
            // Add welcome message if provided
            $welcomeMessage = $_POST['welcome_message'] ?? '';
            $levelId = $_POST['level_id'] ?? null;
            
            if (!empty($welcomeMessage)) {
                addCharacterMessage($characterId, $welcomeMessage, $levelId);
            }
            
            jsonResponse(['success' => true, 'character_id' => $characterId, 'message' => 'تم إضافة الشخصية بنجاح']);
            
        } elseif ($action === 'update') {
            $characterId = $_POST['id'] ?? null;
            
            if (!$characterId) {
                jsonResponse(['success' => false, 'error' => 'معرف الشخصية مطلوب'], 400);
            }
            
            $data = [
                'name' => $_POST['name'] ?? null,
                'description' => $_POST['description'] ?? null
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
                $uploadDir = dirname(__DIR__) . '/assets/images/';
                $result = uploadFile($_FILES['image'], $uploadDir);
                if ($result['success']) {
                    $data['image'] = 'assets/images/' . $result['filename'];
                }
            }
            
            $data = array_filter($data, fn($v) => $v !== null);
            
            updateCharacter($characterId, $data);
            jsonResponse(['success' => true, 'message' => 'تم تحديث الشخصية بنجاح']);
            
        } elseif ($action === 'add_message') {
            $characterId = $_POST['character_id'] ?? null;
            $message = $_POST['message'] ?? '';
            $levelId = $_POST['level_id'] ?? null;
            
            if (!$characterId || empty($message)) {
                jsonResponse(['success' => false, 'error' => 'البيانات غير كاملة'], 400);
            }
            
            $messageId = addCharacterMessage($characterId, $message, $levelId);
            jsonResponse(['success' => true, 'message_id' => $messageId]);
        }
        
        jsonResponse(['success' => false, 'error' => 'إجراء غير صالح'], 400);
        break;
        
    case 'DELETE':
        requireAdmin();
        
        parse_str(file_get_contents('php://input'), $data);
        $characterId = $data['id'] ?? null;
        
        if (!$characterId) {
            jsonResponse(['success' => false, 'error' => 'معرف الشخصية مطلوب'], 400);
        }
        
        deleteCharacter($characterId);
        jsonResponse(['success' => true, 'message' => 'تم حذف الشخصية بنجاح']);
        break;
        
    default:
        jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
}
