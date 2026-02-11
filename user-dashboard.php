<?php
// user-dashboard.php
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

$auth = new Auth();
$quiz = new Quiz();

$user_id = $_SESSION['user_id'];
$user = $auth->getCurrentUser();
$results = $quiz->getUserResults($user_id);
$stats = $quiz->getUserStats($user_id);
$quizzes = $quiz->getAllQuizzes();

// Calculate recent activity (last 5 results)
$recent_activity = array_slice($results, 0, 5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2.5em;
            color: #2196F3;
            font-weight: bold;
            margin: 10px 0;
        }
        .activity-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .activity-icon {
            background: #e3f2fd;
            color: #2196F3;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .quiz-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .quiz-card:hover {
            background: #f5f5f5;
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">User Dashboard</h1>
            </div>
            <div class="nav-in-header">
                <a href="index.php">Home</a>
                <a href="quiz-list.php">Take Quiz</a>
                <a href="logout.php" class="btn danger">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
            <div class="card">
                <h2>Welcome, <?php echo htmlspecialchars($user['fullname']); ?>!</h2>
                <p>Your quiz performance dashboard</p>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Quizzes Taken</h3>
                        <div class="stat-number"><?php echo $stats['total_quizzes']; ?></div>
                        <p>Total quizzes attempted</p>
                    </div>

                    <div class="stat-card">
                        <h3>Average Score</h3>
                        <div class="stat-number"><?php echo round($stats['average_score'], 1); ?>%</div>
                        <p>Your overall performance</p>
                    </div>

                    <div class="stat-card">
                        <h3>Best Score</h3>
                        <div class="stat-number"><?php echo $stats['best_score']; ?>%</div>
                        <p>Your highest score</p>
                    </div>

                    <div class="stat-card">
                        <h3>Accuracy</h3>
                        <div class="stat-number">
                            <?php 
                            if ($stats['total_questions'] > 0) {
                                echo round(($stats['total_correct'] / $stats['total_questions']) * 100, 1);
                            } else {
                                echo "0";
                            }
                            ?>%
                        </div>
                        <p>Correct answers rate</p>
                    </div>
                </div>

                <h3 style="margin-top: 40px;">Recent Activity</h3>
                <div style="margin-top: 20px;">
                    <?php if(count($recent_activity) > 0): ?>
                        <?php foreach($recent_activity as $result): ?>
                        <div class="activity-item">
                            <div class="activity-icon">Q</div>
                            <div>
                                <div style="font-weight: bold; color: #333;">
                                    Completed "<?php echo htmlspecialchars($result['quiz_title']); ?>"
                                </div>
                                <div style="color: #666; font-size: 0.9em;">
                                    Score: <?php echo $result['score']; ?>% | 
                                    <?php echo date('M d, Y', strtotime($result['taken_at'])); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #666; background: #f9f9f9; border-radius: 10px;">
                            No recent activity. Take your first quiz!
                        </div>
                    <?php endif; ?>
                </div>

                <h3 style="margin-top: 40px;">Available Quizzes</h3>
                <div class="quiz-grid" style="margin-top: 20px;">
                    <?php if(count($quizzes) > 0): ?>
                        <?php foreach(array_slice($quizzes, 0, 4) as $quiz_item): ?>
                        <div class="quiz-card" onclick="window.location='take-quiz.php?id=<?php echo $quiz_item['id']; ?>'">
                            <h4 style="margin-bottom: 10px; color: #333;"><?php echo htmlspecialchars($quiz_item['title']); ?></h4>
                            <p style="color: #666; margin-bottom: 15px;"><?php echo htmlspecialchars($quiz_item['description']); ?></p>
                            <div style="display: flex; justify-content: space-between; color: #888; font-size: 0.9em;">
                                <span><?php echo $quiz_item['question_count']; ?> questions</span>
                                <span><?php echo htmlspecialchars($quiz_item['category']); ?></span>
                            </div>
                            <div style="margin-top: 15px;">
                                <span style="background: #e3f2fd; color: #2196F3; padding: 5px 15px; border-radius: 20px; font-size: 0.85em;">
                                    Take Quiz
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1/-1; text-align: center; color: #666; padding: 40px;">
                            <h4>No quizzes available yet</h4>
                            <p>Check back later or ask admin to create quizzes</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 40px; text-align: center;">
                    <button onclick="window.location='quiz-list.php'" class="btn primary">Browse All Quizzes</button>
                    <button onclick="window.location='index.php'" class="btn">Back to Home</button>
                </div>
            </div>
        </div>
    </main>
</body>
</html>