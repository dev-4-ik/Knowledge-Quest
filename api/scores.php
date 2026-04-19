<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Scores API
 */

require_once '../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $userId = $_GET['user_id'] ?? null;
        
        if ($userId) {
            // Get scores for specific user
            $scores = getUserScores($userId);
            jsonResponse(['success' => true, 'scores' => $scores]);
        } else {
            // Get leaderboard
            $limit = $_GET['limit'] ?? 50;
            $leaderboard = getLeaderboard($limit);
            jsonResponse(['success' => true, 'leaderboard' => $leaderboard]);
        }
        break;
        
    case 'POST':
        requireAuth();
        
        $levelId = $_POST['level_id'] ?? null;
        $score = $_POST['score'] ?? 0;
        $correctAnswers = $_POST['correct_answers'] ?? 0;
        $wrongAnswers = $_POST['wrong_answers'] ?? 0;
        $timeBonus = $_POST['time_bonus'] ?? 0;
        $completionTime = $_POST['completion_time'] ?? 0;
        
        $scoreId = saveScore(
            $_SESSION['user_id'],
            $levelId,
            $score,
            $correctAnswers,
            $wrongAnswers,
            $timeBonus,
            $completionTime
        );
        
        // Check for new achievements
        $newAchievements = checkAndAwardAchievements($_SESSION['user_id']);
        
        jsonResponse([
            'success' => true,
            'score_id' => $scoreId,
            'new_achievements' => $newAchievements,
            'message' => 'تم حفظ النتيجة بنجاح'
        ]);
        break;
        
    default:
        jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
}
