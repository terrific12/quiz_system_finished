<?php
// admin-progress.php - Simple progress monitoring
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result_id = $_POST['result_id'];
    $comment = trim($_POST['comment']);
    
    if (!empty($comment)) {
        $stmt = $conn->prepare("UPDATE results SET teacher_comment = ? WHERE id = ?");
        $stmt->execute([$comment, $result_id]);
        $success = "Comment saved successfully!";
    }
}

// Get all student results with user info
$stmt = $conn->query("
    SELECT r.*, u.username, u.fullname, q.title as quiz_title
    FROM results r
    JOIN users u ON r.user_id = u.id
    JOIN quizzes q ON r.quiz_id = q.id
    ORDER BY r.taken_at DESC
    LIMIT 50
");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Progress Monitoring</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .progress-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .progress-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #dee2e6;
        }
        .progress-table td {
            padding: 12px;
            border: 1px solid #dee2e6;
            vertical-align: top;
        }
        .score-cell {
            text-align: center;
            font-weight: bold;
        }
        .score-excellent { color: #28a745; }
        .score-good { color: #17a2b8; }
        .score-average { color: #ffc107; }
        .score-poor { color: #dc3545; }
        .comment-box {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #2196F3;
            margin-bottom: 5px;
        }
        .comment-form {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .comment-input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        .save-btn {
            padding: 8px 15px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .save-btn:hover {
            background: #218838;
        }
        .no-comment {
            color: #6c757d;
            font-style: italic;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">Student Progress Monitoring</h1>
            </div>
            <div class="nav-in-header">
                <a href="admin-dashboard.php">Dashboard</a>
                <a href="index.php">Home</a>
                <a href="logout.php" class="btn danger">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
            <div class="card">
                <h2>Student Quiz Results & Feedback</h2>
                <p>View student performance and add feedback/comments.</p>
                
                <?php if(isset($success)): ?>
                <div class="success-message">
                    ✅ <?php echo $success; ?>
                </div>
                <?php endif; ?>
                
                <!-- Stats Summary -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 25px 0;">
                    <div style="background: #e3f2fd; padding: 20px; border-radius: 10px; text-align: center;">
                        <div style="font-size: 2.5em; font-weight: bold; color: #1976d2;">
                            <?php echo count($results); ?>
                        </div>
                        <div style="color: #0d47a1;">Total Attempts</div>
                    </div>
                    
                    <?php
                    // Calculate average score
                    $avg_score = 0;
                    if (count($results) > 0) {
                        $total_score = 0;
                        foreach($results as $r) {
                            $total_score += $r['score'];
                        }
                        $avg_score = round($total_score / count($results), 1);
                    }
                    ?>
                    
                    <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; text-align: center;">
                        <div style="font-size: 2.5em; font-weight: bold; color: #2e7d32;">
                            <?php echo $avg_score; ?>%
                        </div>
                        <div style="color: #1b5e20;">Average Score</div>
                    </div>
                    
                    <?php
                    // Count commented results
                    $commented = 0;
                    foreach($results as $r) {
                        if (!empty($r['teacher_comment'])) {
                            $commented++;
                        }
                    }
                    ?>
                    
                    <div style="background: #fff3e0; padding: 20px; border-radius: 10px; text-align: center;">
                        <div style="font-size: 2.5em; font-weight: bold; color: #ef6c00;">
                            <?php echo $commented; ?>
                        </div>
                        <div style="color: #e65100;">With Comments</div>
                    </div>
                </div>
                
                <!-- Results Table -->
                <div style="overflow-x: auto;">
                    <table class="progress-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Quiz</th>
                                <th>Score</th>
                                <th>Correct/Total</th>
                                <th>Date</th>
                                <th>Feedback/Comment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($results as $result): 
                                // Determine score class
                                $score_class = '';
                                if ($result['score'] >= 80) $score_class = 'score-excellent';
                                elseif ($result['score'] >= 60) $score_class = 'score-good';
                                elseif ($result['score'] >= 40) $score_class = 'score-average';
                                else $score_class = 'score-poor';
                            ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($result['fullname']); ?></strong><br>
                                    <small style="color: #666;">@<?php echo htmlspecialchars($result['username']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($result['quiz_title']); ?></td>
                                <td class="score-cell <?php echo $score_class; ?>">
                                    <?php echo $result['score']; ?>%
                                </td>
                                <td style="text-align: center;">
                                    <?php echo $result['correct_answers']; ?>/<?php echo $result['total_questions']; ?>
                                </td>
                                <td>
                                    <?php echo date('M d, Y', strtotime($result['taken_at'])); ?><br>
                                    <small style="color: #666;"><?php echo date('h:i A', strtotime($result['taken_at'])); ?></small>
                                </td>
                                <td style="max-width: 300px;">
                                    <?php if(!empty($result['teacher_comment'])): ?>
                                    <div class="comment-box">
                                        <?php echo htmlspecialchars($result['teacher_comment']); ?>
                                    </div>
                                    <?php else: ?>
                                    <div class="no-comment">No feedback yet</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" class="comment-form">
                                        <input type="hidden" name="result_id" value="<?php echo $result['id']; ?>">
                                        <input type="text" name="comment" 
                                               class="comment-input" 
                                               placeholder="Type feedback..."
                                               value="<?php echo htmlspecialchars($result['teacher_comment'] ?? ''); ?>">
                                        <button type="submit" class="save-btn">Save</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if(empty($results)): ?>
                <div style="text-align: center; padding: 50px; color: #666;">
                    <h3>No quiz results yet</h3>
                    <p>Students need to take quizzes first.</p>
                </div>
                <?php endif; ?>
                
                <!-- Quick Stats -->
                <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h3>Performance Summary</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 15px;">
                        <?php
                        $score_ranges = [
                            'Excellent (80-100%)' => 0,
                            'Good (60-79%)' => 0,
                            'Average (40-59%)' => 0,
                            'Poor (0-39%)' => 0
                        ];
                        
                        foreach($results as $r) {
                            if ($r['score'] >= 80) $score_ranges['Excellent (80-100%)']++;
                            elseif ($r['score'] >= 60) $score_ranges['Good (60-79%)']++;
                            elseif ($r['score'] >= 40) $score_ranges['Average (40-59%)']++;
                            else $score_ranges['Poor (0-39%)']++;
                        }
                        
                        foreach($score_ranges as $range => $count):
                        ?>
                        <div style="text-align: center; padding: 15px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <div style="font-size: 1.8em; font-weight: bold; color: #333;">
                                <?php echo $count; ?>
                            </div>
                            <div style="font-size: 0.9em; color: #666;">
                                <?php echo $range; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div style="margin-top: 30px; text-align: center;">
                    <a href="admin-dashboard.php" class="btn primary">Back to Admin Dashboard</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>