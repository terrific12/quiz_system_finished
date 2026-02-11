<?php
// take-quiz.php - UPDATED VERSION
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

$quiz_id = $_GET['id'] ?? 0;
$quiz = new Quiz();
$quiz_data = $quiz->getQuizById($quiz_id);
$questions = $quiz->getQuizQuestions($quiz_id);

if (!$quiz_data || empty($questions)) {
    header("Location: quiz-list.php");
    exit();
}

// Store quiz data in session for result processing
$_SESSION['current_quiz'] = [
    'id' => $quiz_id,
    'title' => $quiz_data['title'],
    'questions' => $questions
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Take Quiz: <?php echo htmlspecialchars($quiz_data['title']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .quiz-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .question-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .question-text {
            color: #333;
            font-size: 1.3em;
            margin-bottom: 20px;
        }
        .option-label {
            display: block;
            background: #f8f9fa;
            padding: 15px 20px;
            margin: 10px 0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .option-label:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        .option-label.selected {
            background: #e3f2fd;
            border-color: #2196F3;
        }
        input[type="radio"]:checked + .option-label {
            background: #e3f2fd;
            border-color: #2196F3;
        }
        input[type="radio"] {
            display: none;
        }
        .progress-bar {
            background: #e0e0e0;
            height: 8px;
            border-radius: 4px;
            margin: 20px 0;
            overflow: hidden;
        }
        .progress-fill {
            background: #2196F3;
            height: 100%;
            transition: width 0.3s ease;
        }
        .question-counter {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title"><?php echo htmlspecialchars($quiz_data['title']); ?></h1>
            </div>
            <div class="nav-in-header">
                <a href="user-dashboard.php">Dashboard</a>
                <a href="logout.php" class="btn danger">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="quiz-container">
            <div class="card">
                <div class="question-counter">
                    Question <span id="currentQuestion">1</span> of <?php echo count($questions); ?>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill" style="width: <?php echo (1/count($questions))*100; ?>%"></div>
                </div>
                
                <form id="quizForm" method="POST" action="process-quiz.php">
                    <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
                    
                    <?php foreach($questions as $index => $question): ?>
                    <div class="question-card" id="question-<?php echo $index; ?>" style="<?php echo $index > 0 ? 'display: none;' : ''; ?>">
                        <div class="question-text">
                            <?php echo ($index + 1) . '. ' . htmlspecialchars($question['question_text']); ?>
                        </div>
                        
                        <?php for($i = 1; $i <= 4; $i++): ?>
                        <div>
                            <input type="radio" 
                                   name="answers[<?php echo $question['id']; ?>]" 
                                   id="q<?php echo $question['id']; ?>_opt<?php echo $i; ?>" 
                                   value="<?php echo $i; ?>"
                                   data-question-id="<?php echo $question['id']; ?>"
                                   data-option="<?php echo $i; ?>">
                            <label for="q<?php echo $question['id']; ?>_opt<?php echo $i; ?>" class="option-label">
                                <?php echo htmlspecialchars($question['option' . $i]); ?>
                            </label>
                        </div>
                        <?php endfor; ?>
                        
                        <div style="margin-top: 30px; display: flex; justify-content: space-between;">
                            <?php if($index > 0): ?>
                            <button type="button" class="btn" onclick="showQuestion(<?php echo $index - 1; ?>)">
                                ← Previous
                            </button>
                            <?php else: ?>
                            <div></div>
                            <?php endif; ?>
                            
                            <?php if($index < count($questions) - 1): ?>
                            <button type="button" class="btn primary" onclick="showQuestion(<?php echo $index + 1; ?>)">
                                Next →
                            </button>
                            <?php else: ?>
                            <button type="button" class="btn primary" onclick="validateAndSubmit()">
                                Submit Quiz
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </form>
                
                <!-- Quick navigation -->
                <div style="margin-top: 30px; text-align: center;">
                    <div style="display: flex; flex-wrap: wrap; gap: 5px; justify-content: center;">
                        <?php for($i = 0; $i < count($questions); $i++): ?>
                        <button type="button" 
                                class="btn small" 
                                onclick="showQuestion(<?php echo $i; ?>)"
                                style="width: 40px; height: 40px; padding: 0;"
                                id="nav-<?php echo $i; ?>">
                            <?php echo $i + 1; ?>
                        </button>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const totalQuestions = <?php echo count($questions); ?>;
        let currentQuestionIndex = 0;
        
        function showQuestion(index) {
            if (index < 0 || index >= totalQuestions) return;
            
            // Hide current question
            document.getElementById(`question-${currentQuestionIndex}`).style.display = 'none';
            document.getElementById(`nav-${currentQuestionIndex}`).classList.remove('primary');
            
            // Show new question
            document.getElementById(`question-${index}`).style.display = 'block';
            document.getElementById(`nav-${index}`).classList.add('primary');
            
            // Update counter and progress
            currentQuestionIndex = index;
            document.getElementById('currentQuestion').textContent = index + 1;
            
            const progress = ((index + 1) / totalQuestions) * 100;
            document.getElementById('progressFill').style.width = `${progress}%`;
            
            // Scroll to top of question
            window.scrollTo({ top: document.querySelector('.quiz-container').offsetTop - 100, behavior: 'smooth' });
        }
        
        function validateAndSubmit() {
            // Check if all questions are answered
            const unanswered = [];
            const questionCards = document.querySelectorAll('.question-card');
            
            questionCards.forEach((card, index) => {
                const questionId = card.querySelector('input[type="radio"]').getAttribute('data-question-id');
                const name = `answers[${questionId}]`;
                const answered = document.querySelector(`input[name="${name}"]:checked`);
                
                if (!answered) {
                    unanswered.push(index + 1);
                }
            });
            
            if (unanswered.length > 0) {
                alert(`Please answer all questions before submitting.\n\nUnanswered questions: ${unanswered.join(', ')}`);
                showQuestion(unanswered[0] - 1); // Go to first unanswered
                return;
            }
            
            // All answered, submit form
            if (confirm('Are you ready to submit your quiz? You cannot change answers after submitting.')) {
                document.getElementById('quizForm').submit();
            }
        }
        
        // Add click handlers to radio buttons to update navigation
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const questionIndex = Array.from(document.querySelectorAll('.question-card'))
                    .findIndex(card => card.contains(this));
                
                // Update navigation button for this question
                const navBtn = document.getElementById(`nav-${questionIndex}`);
                if (navBtn) {
                    navBtn.style.background = '#4CAF50';
                    navBtn.style.color = 'white';
                }
            });
        });
        
        // Initialize first question
        document.getElementById('nav-0').classList.add('primary');
    </script>
</body>
</html>