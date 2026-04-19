<?php
/**
 * رحلة العلم - The Knowledge Quest
 * Questions API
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
            // Get questions by level
            $levelId = $_GET['level_id'] ?? null;
            
            if ($levelId) {
                $questions = getQuestionsByLevel($levelId);
                
                // Add answers to each question
                foreach ($questions as &$question) {
                    $question['answers'] = getAnswersByQuestion($question['id']);
                }
                
                jsonResponse(['success' => true, 'questions' => $questions]);
            } else {
                // Get all questions
                $questions = fetchAll("SELECT q.*, l.name as level_name FROM questions q JOIN levels l ON q.level_id = l.id ORDER BY q.id DESC");
                jsonResponse(['success' => true, 'questions' => $questions]);
            }
            break;
            
        case 'POST':
        requireAdmin();
        
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create') {
            // Create new question
            $questionText = $_POST['question_text'] ?? '';
            $type = $_POST['type'] ?? 'mcq';
            $levelId = $_POST['level_id'] ?? null;
            $hint = $_POST['hint'] ?? null;
            $timeLimit = $_POST['time_limit'] ?? 15;
            $points = $_POST['points'] ?? 10;
            
            if (empty($questionText) || !$levelId) {
                jsonResponse(['success' => false, 'error' => 'البيانات غير كاملة'], 400);
            }
            
            $questionId = createQuestion($questionText, $type, $levelId, $hint, $timeLimit, $points);
            
            // Add answers based on question type
            if ($type === 'mcq') {
                $answers = $_POST['answers'] ?? [];
                $correctAnswer = $_POST['correct_answer'] ?? 0;
                
                foreach ($answers as $index => $answerText) {
                    if (!empty($answerText)) {
                        createAnswer($questionId, $answerText, $index == $correctAnswer);
                    }
                }
            } elseif ($type === 'true_false') {
                $correctAnswer = $_POST['correct_answer'] ?? 0;
                createAnswer($questionId, 'صحيح', $correctAnswer == 0);
                createAnswer($questionId, 'خطأ', $correctAnswer == 1);
            } elseif ($type === 'fill_blank') {
                $correctAnswerText = $_POST['correct_answer_text'] ?? '';
                createAnswer($questionId, $correctAnswerText, true);
            }
            
            jsonResponse(['success' => true, 'question_id' => $questionId, 'message' => 'تم إضافة السؤال بنجاح']);
            
        } elseif ($action === 'update') {
            // Update question
            $questionId = $_POST['id'] ?? null;
            
            if (!$questionId) {
                jsonResponse(['success' => false, 'error' => 'معرف السؤال مطلوب'], 400);
            }
            
            $data = [
                'question_text' => $_POST['question_text'] ?? null,
                'type' => $_POST['type'] ?? null,
                'level_id' => $_POST['level_id'] ?? null,
                'hint' => $_POST['hint'] ?? null,
                'time_limit' => $_POST['time_limit'] ?? null,
                'points' => $_POST['points'] ?? null
            ];
            
            // Remove null values
            $data = array_filter($data, fn($v) => $v !== null);
            
            updateQuestion($questionId, $data);
            
            // Update answers if provided
            if (isset($_POST['answers'])) {
                deleteAnswersByQuestion($questionId);
                
                $answers = $_POST['answers'];
                $correctAnswer = $_POST['correct_answer'] ?? 0;
                
                foreach ($answers as $index => $answerText) {
                    if (!empty($answerText)) {
                        createAnswer($questionId, $answerText, $index == $correctAnswer);
                    }
                }
            }
            
            jsonResponse(['success' => true, 'message' => 'تم تحديث السؤال بنجاح']);
        }
        
        jsonResponse(['success' => false, 'error' => 'إجراء غير صالح'], 400);
        break;
        
    case 'DELETE':
        requireAdmin();
        
        parse_str(file_get_contents('php://input'), $data);
        $questionId = $data['id'] ?? null;
        
        if (!$questionId) {
            jsonResponse(['success' => false, 'error' => 'معرف السؤال مطلوب'], 400);
        }
        
        deleteQuestion($questionId);
        jsonResponse(['success' => true, 'message' => 'تم حذف السؤال بنجاح']);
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
