<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Helper Functions
 */

require_once 'db.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==================== AUTHENTICATION FUNCTIONS ====================

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return fetchOne(
        "SELECT * FROM users WHERE id = ?",
        [$_SESSION['user_id']]
    );
}

function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: /knowledge-quest/pages/login.php');
        exit;
    }
}

function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        header('Location: /knowledge-quest/pages/user/dashboard.php');
        exit;
    }
}

// ==================== USER FUNCTIONS ====================

function getUserById($userId) {
    return fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
}

function getUserByEmail($email) {
    return fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
}

function createUser($name, $email, $password, $role = 'user') {
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    executeQuery(
        "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)",
        [$name, $email, $hashedPassword, $role]
    );
    
    $userId = getLastInsertId();
    
    // Initialize user progress for all levels
    initializeUserProgress($userId);
    
    // Initialize default power-ups
    initializeUserPowerUps($userId);
    
    return $userId;
}

function updateUserProfile($userId, $data) {
    $allowedFields = ['name', 'email', 'photo_profile'];
    $updates = [];
    $params = [];
    
    foreach ($data as $key => $value) {
        if (in_array($key, $allowedFields)) {
            $updates[] = "$key = ?";
            $params[] = $value;
        }
    }
    
    if (empty($updates)) return false;
    
    $params[] = $userId;
    $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
    
    executeQuery($sql, $params);
    return true;
}

// ==================== LEVEL FUNCTIONS ====================

function getAllLevels() {
    return fetchAll("SELECT * FROM levels ORDER BY order_num ASC");
}

function getLevelById($levelId) {
    return fetchOne("SELECT * FROM levels WHERE id = ?", [$levelId]);
}

function createLevel($name, $description, $difficulty, $orderNum, $unlockScore = 0) {
    executeQuery(
        "INSERT INTO levels (name, description, difficulty, order_num, unlock_score) VALUES (?, ?, ?, ?, ?)",
        [$name, $description, $difficulty, $orderNum, $unlockScore]
    );
    return getLastInsertId();
}

function updateLevel($levelId, $data) {
    $allowedFields = ['name', 'description', 'difficulty', 'order_num', 'unlock_score'];
    $updates = [];
    $params = [];
    
    foreach ($data as $key => $value) {
        if (in_array($key, $allowedFields)) {
            $updates[] = "$key = ?";
            $params[] = $value;
        }
    }
    
    if (empty($updates)) return false;
    
    $params[] = $levelId;
    $sql = "UPDATE levels SET " . implode(', ', $updates) . " WHERE id = ?";
    
    executeQuery($sql, $params);
    return true;
}

function deleteLevel($levelId) {
    executeQuery("DELETE FROM levels WHERE id = ?", [$levelId]);
}

// ==================== QUESTION FUNCTIONS ====================

function getQuestionsByLevel($levelId, $limit = null) {
    $sql = "SELECT * FROM questions WHERE level_id = ? ORDER BY RAND()";
    $params = [$levelId];
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }
    
    return fetchAll($sql, $params);
}

function getQuestionById($questionId) {
    return fetchOne("SELECT * FROM questions WHERE id = ?", [$questionId]);
}

function getQuestionWithAnswers($questionId) {
    $question = getQuestionById($questionId);
    if (!$question) return null;
    
    $question['answers'] = fetchAll(
        "SELECT * FROM answers WHERE question_id = ?",
        [$questionId]
    );
    
    return $question;
}

function createQuestion($questionText, $type, $levelId, $hint = null, $timeLimit = 15, $points = 10) {
    executeQuery(
        "INSERT INTO questions (question_text, type, level_id, hint, time_limit, points) VALUES (?, ?, ?, ?, ?, ?)",
        [$questionText, $type, $levelId, $hint, $timeLimit, $points]
    );
    return getLastInsertId();
}

function updateQuestion($questionId, $data) {
    $allowedFields = ['question_text', 'type', 'level_id', 'hint', 'time_limit', 'points'];
    $updates = [];
    $params = [];
    
    foreach ($data as $key => $value) {
        if (in_array($key, $allowedFields)) {
            $updates[] = "$key = ?";
            $params[] = $value;
        }
    }
    
    if (empty($updates)) return false;
    
    $params[] = $questionId;
    $sql = "UPDATE questions SET " . implode(', ', $updates) . " WHERE id = ?";
    
    executeQuery($sql, $params);
    return true;
}

function deleteQuestion($questionId) {
    executeQuery("DELETE FROM questions WHERE id = ?", [$questionId]);
}

// ==================== ANSWER FUNCTIONS ====================

function getAnswersByQuestion($questionId) {
    return fetchAll("SELECT * FROM answers WHERE question_id = ?", [$questionId]);
}

function createAnswer($questionId, $answerText, $isCorrect = false) {
    executeQuery(
        "INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)",
        [$questionId, $answerText, $isCorrect ? 1 : 0]
    );
    return getLastInsertId();
}

function updateAnswer($answerId, $answerText, $isCorrect) {
    executeQuery(
        "UPDATE answers SET answer_text = ?, is_correct = ? WHERE id = ?",
        [$answerText, $isCorrect ? 1 : 0, $answerId]
    );
}

function deleteAnswer($answerId) {
    executeQuery("DELETE FROM answers WHERE id = ?", [$answerId]);
}

function deleteAnswersByQuestion($questionId) {
    executeQuery("DELETE FROM answers WHERE question_id = ?", [$questionId]);
}

// ==================== CHARACTER FUNCTIONS ====================

function getAllCharacters() {
    return fetchAll("SELECT * FROM characters ORDER BY id ASC");
}

function getCharacterById($characterId) {
    return fetchOne("SELECT * FROM characters WHERE id = ?", [$characterId]);
}

function getCharacterMessages($characterId, $levelId = null) {
    $sql = "SELECT * FROM character_messages WHERE character_id = ?";
    $params = [$characterId];
    
    if ($levelId) {
        $sql .= " AND (level_id = ? OR level_id IS NULL)";
        $params[] = $levelId;
    }
    
    return fetchAll($sql, $params);
}

function createCharacter($name, $image, $description) {
    executeQuery(
        "INSERT INTO characters (name, image, description) VALUES (?, ?, ?)",
        [$name, $image, $description]
    );
    return getLastInsertId();
}

function updateCharacter($characterId, $data) {
    $allowedFields = ['name', 'image', 'description'];
    $updates = [];
    $params = [];
    
    foreach ($data as $key => $value) {
        if (in_array($key, $allowedFields)) {
            $updates[] = "$key = ?";
            $params[] = $value;
        }
    }
    
    if (empty($updates)) return false;
    
    $params[] = $characterId;
    $sql = "UPDATE characters SET " . implode(', ', $updates) . " WHERE id = ?";
    
    executeQuery($sql, $params);
    return true;
}

function deleteCharacter($characterId) {
    executeQuery("DELETE FROM characters WHERE id = ?", [$characterId]);
}

function addCharacterMessage($characterId, $message, $levelId = null) {
    executeQuery(
        "INSERT INTO character_messages (character_id, message, level_id) VALUES (?, ?, ?)",
        [$characterId, $message, $levelId]
    );
    return getLastInsertId();
}

// ==================== SCORE FUNCTIONS ====================

function saveScore($userId, $levelId, $score, $correctAnswers, $wrongAnswers, $timeBonus, $completionTime) {
    executeQuery(
        "INSERT INTO scores (user_id, level_id, score, correct_answers, wrong_answers, time_bonus, completion_time) VALUES (?, ?, ?, ?, ?, ?, ?)",
        [$userId, $levelId, $score, $correctAnswers, $wrongAnswers, $timeBonus, $completionTime]
    );
    
    // Update user progress
    updateUserProgress($userId, $levelId, $score);
    
    return getLastInsertId();
}

function getUserScores($userId) {
    return fetchAll(
        "SELECT s.*, l.name as level_name FROM scores s 
         LEFT JOIN levels l ON s.level_id = l.id 
         WHERE s.user_id = ? ORDER BY s.played_at DESC",
        [$userId]
    );
}

function getLeaderboard($limit = 50) {
    return fetchAll(
        "SELECT u.id, u.name, u.photo_profile, SUM(s.score) as total_score, 
                COUNT(DISTINCT s.level_id) as levels_completed,
                MAX(s.played_at) as last_played
         FROM users u 
         JOIN scores s ON u.id = s.user_id 
         WHERE u.role = 'user'
         GROUP BY u.id, u.name, u.photo_profile 
         ORDER BY total_score DESC 
         LIMIT ?",
        [$limit]
    );
}

function getUserTotalScore($userId) {
    $result = fetchOne(
        "SELECT SUM(score) as total FROM scores WHERE user_id = ?",
        [$userId]
    );
    return $result['total'] ?? 0;
}

// ==================== USER PROGRESS FUNCTIONS ====================

function initializeUserProgress($userId) {
    $levels = getAllLevels();
    $firstLevel = true;
    
    foreach ($levels as $level) {
        $isUnlocked = $firstLevel ? 1 : 0;
        executeQuery(
            "INSERT INTO user_progress (user_id, level_id, is_unlocked) VALUES (?, ?, ?)",
            [$userId, $level['id'], $isUnlocked]
        );
        $firstLevel = false;
    }
}

function getUserProgress($userId) {
    return fetchAll(
        "SELECT up.*, l.name as level_name, l.difficulty, l.order_num 
         FROM user_progress up 
         JOIN levels l ON up.level_id = l.id 
         WHERE up.user_id = ? 
         ORDER BY l.order_num ASC",
        [$userId]
    );
}

function updateUserProgress($userId, $levelId, $score) {
    // Mark current level as completed
    executeQuery(
        "UPDATE user_progress SET is_completed = 1, best_score = GREATEST(best_score, ?), completed_at = NOW() 
         WHERE user_id = ? AND level_id = ?",
        [$score, $userId, $levelId]
    );
    
    // Unlock next level
    $currentLevel = getLevelById($levelId);
    $nextLevel = fetchOne(
        "SELECT * FROM levels WHERE order_num > ? ORDER BY order_num ASC LIMIT 1",
        [$currentLevel['order_num']]
    );
    
    if ($nextLevel) {
        executeQuery(
            "UPDATE user_progress SET is_unlocked = 1 WHERE user_id = ? AND level_id = ?",
            [$userId, $nextLevel['id']]
        );
    }
}

function isLevelUnlocked($userId, $levelId) {
    $progress = fetchOne(
        "SELECT is_unlocked FROM user_progress WHERE user_id = ? AND level_id = ?",
        [$userId, $levelId]
    );
    return $progress && $progress['is_unlocked'];
}

// ==================== POWER-UP FUNCTIONS ====================

function getAllPowerUps() {
    return fetchAll("SELECT * FROM power_ups ORDER BY id ASC");
}

function initializeUserPowerUps($userId) {
    $powerUps = getAllPowerUps();
    foreach ($powerUps as $powerUp) {
        executeQuery(
            "INSERT INTO user_power_ups (user_id, power_up_id, quantity) VALUES (?, ?, 1)",
            [$userId, $powerUp['id']]
        );
    }
}

function getUserPowerUps($userId) {
    return fetchAll(
        "SELECT up.*, pu.name, pu.description, pu.icon, pu.effect_type, pu.effect_value, pu.cost 
         FROM user_power_ups up 
         JOIN power_ups pu ON up.power_up_id = pu.id 
         WHERE up.user_id = ?",
        [$userId]
    );
}

function usePowerUp($userId, $powerUpId) {
    $result = executeQuery(
        "UPDATE user_power_ups SET quantity = quantity - 1 
         WHERE user_id = ? AND power_up_id = ? AND quantity > 0",
        [$userId, $powerUpId]
    );
    return $result->rowCount() > 0;
}

function addPowerUpToUser($userId, $powerUpId, $quantity = 1) {
    executeQuery(
        "INSERT INTO user_power_ups (user_id, power_up_id, quantity) 
         VALUES (?, ?, ?) 
         ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)",
        [$userId, $powerUpId, $quantity]
    );
}

// ==================== ACHIEVEMENT FUNCTIONS ====================

function getAllAchievements() {
    return fetchAll("SELECT * FROM achievements ORDER BY id ASC");
}

function getUserAchievements($userId) {
    return fetchAll(
        "SELECT ua.*, a.name, a.description, a.icon, a.requirement_type, a.requirement_value 
         FROM user_achievements ua 
         JOIN achievements a ON ua.achievement_id = a.id 
         WHERE ua.user_id = ? 
         ORDER BY ua.earned_at DESC",
        [$userId]
    );
}

function checkAndAwardAchievements($userId) {
    $newAchievements = [];
    $user = getUserById($userId);
    $totalScore = getUserTotalScore($userId);
    $progress = getUserProgress($userId);
    
    $completedLevels = count(array_filter($progress, fn($p) => $p['is_completed']));
    $unlockedAchievements = array_column(getUserAchievements($userId), 'achievement_id');
    
    $allAchievements = getAllAchievements();
    
    foreach ($allAchievements as $achievement) {
        if (in_array($achievement['id'], $unlockedAchievements)) continue;
        
        $earned = false;
        
        switch ($achievement['requirement_type']) {
            case 'levels_completed':
                if ($completedLevels >= $achievement['requirement_value']) {
                    $earned = true;
                }
                break;
            case 'total_score':
                if ($totalScore >= $achievement['requirement_value']) {
                    $earned = true;
                }
                break;
        }
        
        if ($earned) {
            awardAchievement($userId, $achievement['id']);
            $newAchievements[] = $achievement;
        }
    }
    
    return $newAchievements;
}

function awardAchievement($userId, $achievementId) {
    executeQuery(
        "INSERT INTO user_achievements (user_id, achievement_id) VALUES (?, ?)",
        [$userId, $achievementId]
    );
}

// ==================== UTILITY FUNCTIONS ====================

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function uploadFile($file, $destination, $allowedTypes = ['image/jpeg', 'image/png', 'image/gif']) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'error' => 'No file uploaded'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }
    
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File too large'];
    }
    
    // Convert destination to absolute path if it's relative
    if (!is_dir($destination)) {
        if (!mkdir($destination, 0755, true)) {
            return ['success' => false, 'error' => 'Failed to create upload directory'];
        }
    }
    
    $filename = uniqid() . '_' . basename($file['name']);
    $filepath = $destination . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $filepath];
    }
    
    return ['success' => false, 'error' => 'Failed to upload file'];
}
