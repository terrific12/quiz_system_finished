<?php
// quiz-result.php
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

// Check if result data exists in session
if (!isset($_SESSION['quiz_result'])) {
    header("Location: quiz-list.php");
    exit();
}

$result = $_SESSION['quiz_result'];
$auth = new Auth();
$quiz = new Quiz();

// Clear the result from session after displaying
unset($_SESSION['quiz_result']);

// Get user info
$user = $auth->getCurrentUser();

// Calculate performance message
$performance = '';
$color = '';
if ($result['score'] >= 90) {
    $performance = 'Excellent!';
    $color = '#4CAF50';
} elseif ($result['score'] >= 70) {
    $performance = 'Good Job!';
    $color = '#2196F3';
} elseif ($result['score'] >= 50) {
    $performance = 'Not Bad!';
    $color = '#FF9800';
} else {
    $performance = 'Keep Practicing!';
    $color = '#F44336';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Results</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .result-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .result-card {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .score-circle {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 30px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5em;
            font-weight: bold;
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .performance-badge {
            display: inline-block;
            padding: 10px 25px;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: bold;
            margin: 20px 0;
            color: white;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        .stat-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-value {
            font-size: 2em;
            font-weight: bold;
            color: #333;
            margin: 10px 0;
        }
        .stat-label {
            color: #666;
            font-size: 0.9em;
        }
        .progress-bar {
            width: 100%;
            height: 10px;
            background: #e0e0e0;
            border-radius: 5px;
            margin: 20px 0;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(to right, #4CAF50, #8BC34A);
            transition: width 0.5s ease;
        }
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">Quiz Results</h1>
            </div>
            <div class="nav-in-header">
                <a href="user-dashboard.php">Dashboard</a>
                <a href="quiz-list.php">Take Another Quiz</a>
                <a href="logout.php" class="btn danger">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="result-container">
            <div class="result-card">
                <h2>Quiz Completed!</h2>
                <p>Here are your results, <?php echo htmlspecialchars($user['fullname']); ?>!</p>
                
                <!-- Performance Badge -->
                <div class="performance-badge" style="background: <?php echo $color; ?>">
                    <?php echo $performance; ?>
                </div>
                
                <!-- Score Circle -->
                <div class="score-circle">
                    <?php echo $result['score']; ?>%
                </div>
                
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $result['correct']; ?></div>
                        <div class="stat-label">Correct Answers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $result['total'] - $result['correct']; ?></div>
                        <div class="stat-label">Incorrect Answers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $result['total']; ?></div>
                        <div class="stat-label">Total Questions</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?php echo round($result['score'], 1); ?>%</div>
                        <div class="stat-label">Final Score</div>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $result['score']; ?>%"></div>
                </div>
                
                <!-- Performance Message -->
                <div style="margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h3>How did you do?</h3>
                    <p>
                        <?php if ($result['score'] >= 90): ?>
                            Outstanding performance! You've mastered this topic. 🎉
                        <?php elseif ($result['score'] >= 70): ?>
                            Great work! You have a solid understanding. 👍
                        <?php elseif ($result['score'] >= 50): ?>
                            Good effort! Review the topics you missed. 📚
                        <?php else: ?>
                            Keep practicing! Every attempt makes you better. 💪
                        <?php endif; ?>
                    </p>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button onclick="window.location='user-dashboard.php'" class="btn primary">
                        View Dashboard
                    </button>
                    <button onclick="window.location='quiz-list.php'" class="btn">
                        Take Another Quiz
                    </button>
                    <button onclick="window.print()" class="btn">
                        Print Results
                    </button>
                    <button onclick="window.location='index.php'" class="btn">
                        Back to Home
                    </button>
                </div>
                
                <!-- Share Results (Optional) -->
                <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee;">
                    <p style="color: #666; font-size: 0.9em;">
                        <small>Result saved to your dashboard. You can view all your quiz history there.</small>
                    </p>
                </div>
            </div>
        </div>
    </main>
    
    <script>
        // Add some animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate progress bar
            const progressFill = document.querySelector('.progress-fill');
            const finalWidth = progressFill.style.width;
            progressFill.style.width = '0%';
            
            setTimeout(() => {
                progressFill.style.transition = 'width 1.5s ease-in-out';
                progressFill.style.width = finalWidth;
            }, 500);
            
            // Add confetti for high scores
            <?php if ($result['score'] >= 90): ?>
            setTimeout(() => {
                if (typeof confetti === 'function') {
                    confetti({
                        particleCount: 100,
                        spread: 70,
                        origin: { y: 0.6 }
                    });
                }
            }, 1000);
            <?php endif; ?>
        });
        
        // Simple confetti function if not available
        if (typeof confetti === 'undefined') {
            function confetti(options) {
                console.log('🎉 Great job! Score: <?php echo $result['score']; ?>%');
            }
        }
    </script>
    
    <!-- Optional: Add confetti library for celebration -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
</body>
</html>