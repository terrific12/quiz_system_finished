<?php
// save-result.php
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
    $score = $_POST['score'] ?? 0;
    $correct = $_POST['correct'] ?? 0;
    $total = $_POST['total'] ?? 0;
    $quiz_id = $_POST['quiz_id'] ?? 0;
    
    $user_id = $_SESSION['user_id'];
    
    // Save to database
    $quiz = new Quiz();
    $quiz->saveResult($user_id, $quiz_id, $score, $total, $correct);
    
    // Store in session for results page
    $_SESSION['quiz_result'] = [
        'score' => $score,
        'correct' => $correct,
        'total' => $total,
        'quiz_id' => $quiz_id
    ];
    
    // Redirect to results page
    header("Location: quiz-result.php");
    exit();
} else {
    header("Location: quiz-list.php");
    exit();
}
?>