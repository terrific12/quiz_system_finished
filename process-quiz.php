<?php
// process-quiz.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/auth.php';
require_once 'includes/quiz.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quiz_id = $_POST['quiz_id'] ?? 0;
    $user_answers = $_POST['answers'] ?? [];
    
    // Get quiz data from session
    $quiz_data = $_SESSION['current_quiz'] ?? null;
    
    if (!$quiz_data || $quiz_data['id'] != $quiz_id) {
        // Fallback: get from database
        $quiz = new Quiz();
        $quiz_data = [
            'id' => $quiz_id,
            'questions' => $quiz->getQuizQuestions($quiz_id)
        ];
    }
    
    // Calculate score
    $correct_count = 0;
    $total_questions = count($quiz_data['questions']);
    
    foreach($quiz_data['questions'] as $question) {
        $question_id = $question['id'];
        $user_answer = $user_answers[$question_id] ?? null;
        
        // Database stores correct_answer as 1-4, user_answer should be 1-4
        if ($user_answer && $user_answer == $question['correct_answer']) {
            $correct_count++;
        }
    }
    
    // Calculate percentage
    $score = ($total_questions > 0) ? ($correct_count / $total_questions) * 100 : 0;
    $score = round($score, 2);
    
    // Save result to database
    $quiz = new Quiz();
    $result_saved = $quiz->saveResult(
        $_SESSION['user_id'],
        $quiz_id,
        $score,
        $total_questions,
        $correct_count
    );
    
    // Store result in session for results page
    $_SESSION['quiz_result'] = [
        'score' => $score,
        'correct' => $correct_count,
        'total' => $total_questions,
        'quiz_id' => $quiz_id,
        'saved' => $result_saved
    ];
    
    // Clear current quiz data
    unset($_SESSION['current_quiz']);
    
    // Redirect to results page
    header("Location: quiz-result.php");
    exit();
    
} else {
    // Not a POST request, redirect to quiz list
    header("Location: quiz-list.php");
    exit();
}
?>