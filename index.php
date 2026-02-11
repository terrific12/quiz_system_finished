<?php
// index.php - SIMPLIFIED VERSION
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/auth.php';
require_once 'includes/quiz.php';

$error = '';
$quizzes = [];

try {
    $auth = new Auth();
    $quiz = new Quiz();
    $quizzes = $quiz->getAllQuizzes();
} catch(Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .quiz-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .quiz-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <?php if($error): ?>
    <div style="background: #ffebee; color: #c62828; padding: 20px; margin: 20px; border-radius: 10px; text-align: center;">
        <h3>System Error</h3>
        <p><?php echo htmlspecialchars($error); ?></p>
        <p>Please run the setup: <a href="fix-setup.php">Setup Database</a></p>
    </div>
    <?php endif; ?>

    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">Online Quiz System</h1>
            </div>
            <div class="nav-in-header">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="user-dashboard.php">Dashboard</a>
                    <a href="quiz-list.php">Take Quiz</a>
                    <a href="logout.php" class="btn danger">Logout</a>
                <?php elseif(isset($_SESSION['admin_id'])): ?>
                    <a href="logout.php" class="btn danger">Logout</a>
                <?php else: ?>
                    <a href="user-login.php">User Login</a>
                    <a href="user-register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <div class="card">
            <h2>Welcome to Quiz System</h2>
            <p>Test your knowledge with our interactive quizzes</p>
            
            <?php if(!empty($quizzes)): ?>
                <div class="quiz-grid">
                    <?php foreach($quizzes as $quiz_item): ?>
                    <div class="quiz-card" onclick="window.location='take-quiz.php?id=<?php echo $quiz_item['id']; ?>'">
                        <h3><?php echo htmlspecialchars($quiz_item['title']); ?></h3>
                        <p><?php echo htmlspecialchars($quiz_item['description']); ?></p>
                        <div style="display: flex; justify-content: space-between; color: #666; font-size: 0.9em; margin-top: 15px;">
                            <span>📝 <?php echo $quiz_item['question_count']; ?> questions</span>
                            <span>📚 <?php echo htmlspecialchars($quiz_item['category']); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; background: #f5f5f5; border-radius: 10px; margin-top: 30px;">
                    <h3>No Quizzes Available</h3>
                    <p>Login as admin to create quizzes</p>
                    <div style="margin-top: 20px;">
                        <a href="admin-login.php" class="btn primary">Admin Login</a>
                        <a href="user-login.php" class="btn">User Login</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>