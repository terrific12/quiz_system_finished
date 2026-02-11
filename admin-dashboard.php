<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/quiz.php';

$auth = new Auth();
$quiz = new Quiz();

if(!$auth->isAdminLoggedIn()) {
    header("Location: admin-login.php");
    exit();
}

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['create_quiz'])) {
        // Create new quiz
        $questions = [];
        for($i = 0; $i < count($_POST['question_text']); $i++) {
            $questions[] = [
                'text' => $_POST['question_text'][$i],
                'option1' => $_POST['option1'][$i],
                'option2' => $_POST['option2'][$i],
                'option3' => $_POST['option3'][$i],
                'option4' => $_POST['option4'][$i],
                'correct_answer' => $_POST['correct_answer'][$i]
            ];
        }
        
        $quiz_id = $quiz->createQuiz(
            $_POST['title'],
            $_POST['description'],
            $_POST['category'],
            $_SESSION['admin_id'],
            $questions
        );
        
        if($quiz_id) {
            $message = "Quiz created successfully!";
        }
    }
    
    if(isset($_POST['delete_quiz'])) {
        $quiz->deleteQuiz($_POST['quiz_id']);
        $message = "Quiz deleted successfully!";
    }
}

$quizzes = $quiz->getAllQuizzes();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">Admin Dashboard</h1>
            </div>
            <div class="nav-in-header">
                <a href="index.php">Home</a>
                                <a href="logout.php" class="btn danger">Logout</a>
                            <div style="margin: 15px 0; text-align: center;">
    <button onclick="window.location='admin-progress.php'" class="btn primary" style="padding: 12px 15px; font-size: 1.1em;">
        <i class="fas fa-chart-line"></i> View Student Progress
    </button>

            </div>
        </div>
    </header>

    <main>
        <div class="card">
            <h2>Welcome, <?= $_SESSION['admin_fullname'] ?></h2>
            
            <!-- Create Quiz Form -->
            <h3>Create New Quiz</h3>
            <form method="POST">
                <div class="form-row">
                    <label>Quiz Title</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-row">
                    <label>Description</label>
                    <textarea name="description" rows="3"></textarea>
                </div>
                
                <div class="form-row">
                    <label>Category</label>
                    <input type="text" name="category" value="General">
                </div>
                
                <!-- Questions Section -->
                <div id="questions-container">
                    <h4>Questions</h4>
                    <div class="question-item">
                        <div class="form-row">
                            <label>Question 1</label>
                            <textarea name="question_text[]" required></textarea>
                        </div>
                        <div class="form-row">
                            <label>Option 1</label>
                            <input type="text" name="option1[]" required>
                        </div>
                        <div class="form-row">
                            <label>Option 2</label>
                            <input type="text" name="option2[]" required>
                        </div>
                        <div class="form-row">
                            <label>Option 3</label>
                            <input type="text" name="option3[]" required>
                        </div>
                        <div class="form-row">
                            <label>Option 4</label>
                            <input type="text" name="option4[]" required>
                        </div>
                        <div class="form-row">
                            <label>Correct Answer (1-4)</label>
                            <input type="number" name="correct_answer[]" min="1" max="4" required>
                        </div>
                    </div>
                </div>
                
                <button type="button" onclick="addQuestion()" class="btn">Add Question</button>
                <button type="submit" name="create_quiz" class="btn primary">Create Quiz</button>
            </form>
            
            <!-- Existing Quizzes -->
            <h3>Existing Quizzes</h3>
            <div class="quiz-grid">
                <?php foreach($quizzes as $q): ?>
                <div class="quiz-card">
                    <h4><?= $q['title'] ?></h4>
                    <p><?= $q['description'] ?></p>
                    <p><strong>Category:</strong> <?= $q['category'] ?></p>
                    <p><strong>Questions:</strong> <?= $q['question_count'] ?></p>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="quiz_id" value="<?= $q['id'] ?>">
                        <button type="submit" name="delete_quiz" class="btn danger">Delete</button>
                    </form>
                    <a href="edit-quiz.php?id=<?= $q['id'] ?>" class="btn">Edit</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <script>
    function addQuestion() {
        const container = document.getElementById('questions-container');
        const count = container.querySelectorAll('.question-item').length + 1;
        
        const newQuestion = document.createElement('div');
        newQuestion.className = 'question-item';
        newQuestion.innerHTML = `
            <div class="form-row">
                <label>Question ${count}</label>
                <textarea name="question_text[]" required></textarea>
            </div>
            <div class="form-row">
                <label>Option 1</label>
                <input type="text" name="option1[]" required>
            </div>
            <div class="form-row">
                <label>Option 2</label>
                <input type="text" name="option2[]" required>
            </div>
            <div class="form-row">
                <label>Option 3</label>
                <input type="text" name="option3[]" required>
            </div>
            <div class="form-row">
                <label>Option 4</label>
                <input type="text" name="option4[]" required>
            </div>
            <div class="form-row">
                <label>Correct Answer (1-4)</label>
                <input type="number" name="correct_answer[]" min="1" max="4" required>
            </div>
        `;
        
        container.appendChild(newQuestion);
    }
    </script>
</body>
</html>