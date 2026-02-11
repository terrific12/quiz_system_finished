<?php
// quiz-list.php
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

$quiz = new Quiz();
$quizzes = $quiz->getAllQuizzes();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Quizzes</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .quiz-list-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .quiz-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .quiz-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        .quiz-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.5em;
        }
        .quiz-card p {
            color: #666;
            margin-bottom: 20px;
        }
        .quiz-meta {
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 0.9em;
            margin-bottom: 20px;
        }
        .quiz-tag {
            background: #e3f2fd;
            color: #2196F3;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            display: inline-block;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">Available Quizzes</h1>
            </div>
            <div class="nav-in-header">
                <a href="index.php">Home</a>
                <a href="user-dashboard.php">Dashboard</a>
                <a href="logout.php" class="btn danger">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="quiz-list-container">
            <div class="card">
                <h2>Browse Quizzes</h2>
                <p>Choose a quiz to test your knowledge</p>

                <div class="quiz-grid" id="quizGrid">
                    <?php if(count($quizzes) > 0): ?>
                        <?php foreach($quizzes as $quiz_item): ?>
                        <div class="quiz-card" onclick="window.location='take-quiz.php?id=<?php echo $quiz_item['id']; ?>'">
                            <h3><?php echo htmlspecialchars($quiz_item['title']); ?></h3>
                            <p><?php echo htmlspecialchars($quiz_item['description']); ?></p>
                            <div class="quiz-meta">
                                <span>📝 <?php echo $quiz_item['question_count']; ?> questions</span>
                                <span>📚 <?php echo htmlspecialchars($quiz_item['category']); ?></span>
                            </div>
                            <span class="quiz-tag">Take Quiz →</span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1/-1; text-align: center; color: #666; padding: 60px;">
                            <h3 style="color: #333; margin-bottom: 15px;">No Quizzes Available</h3>
                            <p>Check back later for new quizzes!</p>
                            <button onclick="window.location='index.php'" class="btn" style="margin-top: 20px;">Back to Home</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>